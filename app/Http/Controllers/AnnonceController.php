<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use App\Models\Classe;
use App\Models\Ciblage;
use App\Models\PieceJointe;
use App\Support\Categorie;
use App\Support\EnvoiPush;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * UC03 (consulter), UC04 (rechercher), UC05 (telecharger),
 * UC07 (rediger), UC14 (cibler), UC15 (pieces jointes).
 */
class AnnonceController
{
    /** UC03 + UC04 : liste des annonces publiees, filtrees et ciblees. */
    public function index(Request $request)
    {
        $requete = Annonce::query()
            ->where('statut', 'publiee')
            ->nonArchivees()
            ->visiblesPour($request->user())
            ->with(['auteur', 'ciblages', 'pieces'])
            ->orderByDesc('publiee_le');

        if ($request->filled('recherche')) {
            $mot = trim($request->input('recherche'));
            $requete->where(function ($q) use ($mot) {
                $q->where('titre', 'like', '%' . $mot . '%')
                    ->orWhere('contenu', 'like', '%' . $mot . '%');
            });
        }

        if ($request->filled('categorie')) {
            $requete->where('categorie', $request->input('categorie'));
        }

        if ($request->filled('niveau')) {
            $requete->whereHas('ciblages', function ($q) use ($request) {
                $q->where('type', 'niveau')->where('valeur', $request->input('niveau'));
            });
        }

        if ($request->filled('classe')) {
            $requete->whereHas('ciblages', function ($q) use ($request) {
                $q->where('type', 'classe')->where('valeur', $request->input('classe'));
            });
        }

        $annonces = $requete->paginate(10)->withQueryString();

        return view('annonces.index', [
            'annonces' => $annonces,
            'categories' => Categorie::toutes(),
            'classes' => Classe::orderBy('niveau')->orderBy('nom')->get(),
            'filtres' => $request->only(['recherche', 'categorie', 'niveau', 'classe']),
        ]);
    }

    /**
     * Sonnerie / notification : derniere annonce visible par l'utilisateur.
     * Appele toutes les 20 s par le script du gabarit (UC03).
     */
    public function nouvelles(Request $request)
    {
        $base = Annonce::query()
            ->where('statut', 'publiee')
            ->nonArchivees()
            ->visiblesPour($request->user());

        $derniere = (clone $base)
            ->orderByDesc('publiee_le')
            ->orderByDesc('id')
            ->first(['id', 'titre', 'publiee_le']);

        return response()->json([
            'id' => $derniere?->id,
            'titre' => $derniere?->titre,
            'nombre' => (clone $base)->count(),
        ]);
    }

    /** UC03 : detail d'une annonce + pieces jointes. */
    public function show(Request $request, int $id)
    {
        $annonce = Annonce::with(['auteur', 'valideur', 'ciblages', 'pieces'])->findOrFail($id);

        if (! $this->estVisible($request, $annonce)) {
            abort(403, 'Cette annonce n\'est pas destinée à votre profil.');
        }

        return view('annonces.show', ['annonce' => $annonce]);
    }

    /** UC05 : telechargement d'une piece jointe. */
    public function telecharger(Request $request, int $id)
    {
        $piece = PieceJointe::with('annonce')->findOrFail($id);

        if (! $this->estVisible($request, $piece->annonce)) {
            abort(403, 'Cette pièce jointe n\'est pas destinée à votre profil.');
        }

        if (! Storage::disk('public')->exists($piece->chemin)) {
            abort(404, 'Fichier introuvable sur le serveur.');
        }

        return Storage::disk('public')->download($piece->chemin, $piece->nom_original);
    }

    /**
     * Apercu du document dans le navigateur (type messagerie) :
     * le PDF s'ouvre a l'ecran, on peut ensuite l'enregistrer.
     */
    public function voir(Request $request, int $id)
    {
        $piece = PieceJointe::with('annonce')->findOrFail($id);

        if (! $this->estVisible($request, $piece->annonce)) {
            abort(403, 'Cette pièce jointe n\'est pas destinée à votre profil.');
        }

        if (! Storage::disk('public')->exists($piece->chemin)) {
            abort(404, 'Fichier introuvable sur le serveur.');
        }

        return Storage::disk('public')->response($piece->chemin, $piece->nom_original, [
            'Content-Disposition' => 'inline; filename="' . addslashes($piece->nom_original) . '"',
        ]);
    }

    /** UC07 : formulaire de redaction. */
    public function create(Request $request)
    {
        $utilisateur = $request->user();

        if (! $utilisateur->peutRediger()) {
            abort(403, 'Votre rôle ne permet pas de rédiger une annonce.');
        }

        return view('annonces.create', [
            'categories' => Categorie::toutes(),
            'classes' => Classe::orderBy('niveau')->orderBy('nom')->get(),
            'filieres' => Classe::distinct()->orderBy('filiere')->pluck('filiere'),
            'niveaux' => [1, 2, 3],
        ]);
    }

    /** UC07 + UC10 + UC14 + UC15 : enregistrement de l'annonce. */
    public function store(Request $request)
    {
        $utilisateur = $request->user();

        if (! $utilisateur->peutRediger()) {
            abort(403, 'Votre rôle ne permet pas de rédiger une annonce.');
        }

        $donnees = $request->validate([
            'titre' => ['required', 'string', 'max:150'],
            'contenu' => ['required', 'string', 'max:20000'],
            'categorie' => ['required', Rule::in(Categorie::cles())],
            'action' => ['required', Rule::in(['brouillon', 'soumise', 'publiee'])],
            'cible_ecole' => ['nullable', 'boolean'],
            'cible_personnel' => ['nullable', 'boolean'],
            'niveaux' => ['nullable', 'array'],
            'niveaux.*' => ['integer', Rule::in([1, 2, 3])],
            'filieres' => ['nullable', 'array'],
            'filieres.*' => ['string', 'max:60'],
            'classes' => ['nullable', 'array'],
            'classes.*' => ['string', 'max:10', Rule::exists('classes', 'nom')],
            'pieces' => ['nullable', 'array'],
            'pieces.*' => ['file', 'max:10240'],
        ]);

        /* --- Construction de la cible (UC14) --- */
        $cibles = [];
        if ($request->boolean('cible_ecole')) {
            $cibles[] = ['type' => 'ecole', 'valeur' => 'toutes'];
        }
        if ($request->boolean('cible_personnel')) {
            $cibles[] = ['type' => 'personnel', 'valeur' => 'personnel'];
        }
        foreach ((array) $request->input('niveaux', []) as $n) {
            $cibles[] = ['type' => 'niveau', 'valeur' => (string) (int) $n];
        }
        foreach ((array) $request->input('filieres', []) as $f) {
            $cibles[] = ['type' => 'filiere', 'valeur' => $f];
        }
        foreach ((array) $request->input('classes', []) as $c) {
            $cibles[] = ['type' => 'classe', 'valeur' => $c];
        }
        $cibles = array_values(array_unique($cibles, SORT_REGULAR));

        if (count($cibles) === 0) {
            return back()->withInput()->withErrors(['cible' => 'Choisissez au moins une cible (école, personnel, niveau, filière ou classe).']);
        }

        /* --- Regles du responsable de niveau : il publie pour son niveau --- */
        if ($utilisateur->role === 'resp_niveau') {
            $sonNiveau = $utilisateur->niveauEffetif();
            if ($sonNiveau === null) {
                return back()->withInput()->withErrors(['cible' => 'Votre compte n\'a pas de niveau de responsabilité renseigné.']);
            }
            foreach ($cibles as $c) {
                $ok = ($c['type'] === 'niveau' && (int) $c['valeur'] === $sonNiveau)
                    || ($c['type'] === 'classe' && $this->classeAppartientAuNiveau($c['valeur'], $sonNiveau));
                if (! $ok) {
                    return back()->withInput()->withErrors([
                        'cible' => 'En tant que responsable de niveau, vous ne pouvez cibler que le niveau ' . $sonNiveau . ' et ses classes.',
                    ]);
                }
            }
        }

        /* --- Regles de validation (annexe 2 + UC10) --- */
        $categorie = $donnees['categorie'];
        if ($donnees['action'] === 'publiee') {
            if (! Categorie::publicationDirectePossible($categorie)) {
                return back()->withInput()->withErrors([
                    'action' => 'La catégorie « ' . Categorie::libelle($categorie) . ' » exige une validation : elle ne peut pas être publiée directement.',
                ]);
            }
            if (! $utilisateur->peutPublierDirectement()) {
                return back()->withInput()->withErrors([
                    'action' => 'Votre rôle ne permet pas de publier directement : soumettez l\'annonce à validation.',
                ]);
            }
        }

        if ($donnees['action'] === 'soumise' && ! Categorie::validationRequise($categorie)
            && ! $utilisateur->peutPublierDirectement()) {
            return back()->withInput()->withErrors(['action' => 'Cette catégorie peut être publiée directement.']);
        }

        /* --- Enregistrement --- */
        $statut = $donnees['action'];
        $annonce = Annonce::create([
            'titre' => $donnees['titre'],
            'contenu' => $donnees['contenu'],
            'categorie' => $categorie,
            'statut' => $statut,
            'auteur_id' => $utilisateur->id,
            'soumise_le' => $statut === 'soumise' ? now() : null,
            'publiee_le' => $statut === 'publiee' ? now() : null,
        ]);

        foreach ($cibles as $c) {
            Ciblage::create($c + ['annonce_id' => $annonce->id]);
        }

        /* --- Pieces jointes (UC15) --- */
        foreach ($request->file('pieces', []) as $fichier) {
            if ($fichier === null || ! $fichier->isValid()) {
                continue;
            }
            $chemin = $fichier->store('pieces_jointes', 'public');
            $annonce->pieces()->create([
                'nom_original' => $fichier->getClientOriginalName(),
                'chemin' => $chemin,
                'taille' => $fichier->getSize(),
                'mime' => $fichier->getClientMimeType(),
            ]);
        }

        /* --- Notification push : les abonnes sont prevenus (type messagerie) --- */
        if ($statut === 'publiee') {
            EnvoiPush::envoyer(
                'Nouvelle annonce — DIGITAL-BOARD',
                $donnees['titre'],
                url('/annonce/' . $annonce->id)
            );
        }

        $message = match ($statut) {
            'publiee' => 'Annonce publiée immédiatement (publication directe).',
            'soumise' => 'Annonce soumise au représentant pour validation.',
            default => 'Brouillon enregistré.',
        };

        return redirect('/mes-annonces')->with('succes', $message);
    }

    /** Liste des annonces de l'auteur (tous statuts). */
    public function mes(Request $request)
    {
        $annonces = Annonce::where('auteur_id', $request->user()->id)
            ->with(['ciblages', 'pieces', 'valideur'])
            ->latest()
            ->get();

        return view('annonces.mes', ['annonces' => $annonces]);
    }

    /**
     * Archives : les annonces rangees restent consultables
     * sans saturer la page d'accueil.
     */
    public function archives(Request $request)
    {
        $requete = Annonce::query()
            ->where('statut', 'publiee')
            ->archivees()
            ->visiblesPour($request->user())
            ->with(['auteur', 'ciblages', 'pieces'])
            ->orderByDesc('archivee_le');

        if ($request->filled('recherche')) {
            $mot = trim($request->input('recherche'));
            $requete->where(function ($q) use ($mot) {
                $q->where('titre', 'like', '%' . $mot . '%')
                    ->orWhere('contenu', 'like', '%' . $mot . '%');
            });
        }

        return view('annonces.archives', [
            'annonces' => $requete->paginate(10)->withQueryString(),
            'recherche' => $request->input('recherche', ''),
        ]);
    }

    /** Ranger une annonce dans les archives (l'auteur ou l'admin). */
    public function archiver(Request $request, int $id)
    {
        $annonce = Annonce::findOrFail($id);

        if (! $this->peutRanger($request, $annonce)) {
            abort(403, 'Seul l\'auteur ou un administrateur peut archiver cette annonce.');
        }

        $annonce->update(['archivee_le' => now()]);

        return back()->with('succes', 'Annonce rangée dans les archives. Elle reste consultable depuis la rubrique Archives.');
    }

    /** Remettre une annonce archivee sur le babillard. */
    public function desarchiver(Request $request, int $id)
    {
        $annonce = Annonce::findOrFail($id);

        if (! $this->peutRanger($request, $annonce)) {
            abort(403, 'Seul l\'auteur ou un administrateur peut remettre cette annonce sur le babillard.');
        }

        $annonce->update(['archivee_le' => null]);

        return back()->with('succes', 'Annonce remise sur le babillard.');
    }

    /** L'utilisateur a le droit de ranger cette annonce ? */
    private function peutRanger(Request $request, Annonce $annonce): bool
    {
        $utilisateur = $request->user();

        return $utilisateur !== null
            && ($utilisateur->estAdmin() || $utilisateur->id === $annonce->auteur_id);
    }

    /* ------------------------------------------------------------------ */

    /** L'utilisateur voit-il cette annonce ? */
    private function estVisible(Request $request, Annonce $annonce): bool
    {
        $utilisateur = $request->user();

        if ($utilisateur !== null && ($utilisateur->estAdmin()
            || $utilisateur->id === $annonce->auteur_id
            || $utilisateur->peutValider())) {
            return true;
        }

        if ($annonce->statut !== 'publiee') {
            return false;
        }

        $types = $annonce->ciblages->pluck('type');

        if ($types->contains('ecole')) {
            return true;
        }

        if ($utilisateur === null) {
            return false;
        }

        if ($types->contains('personnel') && $utilisateur->estPersonnel()) {
            return true;
        }

        $niveau = $utilisateur->niveauEffetif();
        if ($niveau !== null && $types->contains('niveau')
            && $annonce->ciblages->where('type', 'niveau')->pluck('valeur')->contains((string) $niveau)) {
            return true;
        }

        if ($utilisateur->classe_id && $utilisateur->classe) {
            if ($types->contains('filiere')
                && $annonce->ciblages->where('type', 'filiere')->pluck('valeur')->contains($utilisateur->classe->filiere)) {
                return true;
            }
            if ($types->contains('classe')
                && $annonce->ciblages->where('type', 'classe')->pluck('valeur')->contains($utilisateur->classe->nom)) {
                return true;
            }
        }

        return false;
    }

    private function classeAppartientAuNiveau(string $nomClasse, int $niveau): bool
    {
        return Classe::where('nom', $nomClasse)->where('niveau', $niveau)->exists();
    }
}
