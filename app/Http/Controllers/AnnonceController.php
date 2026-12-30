<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use App\Models\Classe;
use App\Models\Ciblage;
use App\Models\PieceJointe;
use App\Support\Categorie;
use App\Support\EnvoiPush;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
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
        $utilisateur = $request->user();

        /* Visiteur sans compte : on explique le fonctionnement au lieu
           d'afficher les annonces — tout le monde n'y a pas acces. */
        if ($utilisateur === null) {
            return view('accueil_visiteur');
        }

        /* Etape « dashboard etudiant » : il ne recoit que ce qui le concerne
           (niveau/classe deja filtres par visiblesPour) — donc plus besoin
           de rechercher par niveau ni par classe : mot-cle seul. */
        $estEtudiant = $utilisateur !== null && $utilisateur->estEtudiant();

        $requete = Annonce::query()
            ->where('statut', 'publiee')
            ->nonArchivees()
            ->visiblesPour($utilisateur)
            ->with(['auteur', 'ciblages', 'pieces'])
            ->orderByDesc('publiee_le');

        if ($request->filled('recherche')) {
            $mot = trim($request->input('recherche'));
            $requete->where(function ($q) use ($mot) {
                $q->where('titre', 'like', '%' . $mot . '%')
                    ->orWhere('contenu', 'like', '%' . $mot . '%');
            });
        }

        if (! $estEtudiant && $request->filled('categorie')) {
            $requete->where('categorie', $request->input('categorie'));
        }

        if (! $estEtudiant && $request->filled('niveau')) {
            $requete->whereHas('ciblages', function ($q) use ($request) {
                $q->where('type', 'niveau')->where('valeur', $request->input('niveau'));
            });
        }

        if (! $estEtudiant && $request->filled('classe')) {
            $requete->whereHas('ciblages', function ($q) use ($request) {
                $q->where('type', 'classe')->where('valeur', $request->input('classe'));
            });
        }

        /* --- Dashboard etudiant : regroupement par categorie --- */
        if ($estEtudiant) {
            $annonces = $requete->get();

            return view('annonces.index', [
                'groupes' => $annonces->groupBy('categorie'),   // categorie vide = non presente
                'lus' => DB::table('annonces_lues')
                    ->where('user_id', $utilisateur->id)
                    ->pluck('annonce_id')->flip(),
                'filtres' => $request->only(['recherche']),
                'etudiant' => true,
            ]);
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
        /* Visiteur sans compte : aucune information ne fuit. */
        if ($request->user() === null) {
            return response()->json(['id' => null, 'titre' => null, 'nombre' => 0]);
        }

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
        if ($request->user() === null) {
            return redirect('/connexion');
        }

        $annonce = Annonce::with(['auteur', 'valideur', 'ciblages', 'pieces'])->findOrFail($id);

        if (! $this->estVisible($request, $annonce)) {
            abort(403, 'Cette annonce n\'est pas destinée à votre profil.');
        }

        /* Etape 11 : ouvrir un communique le marque comme lu (badge vert). */
        $request->user()?->marquerLue($annonce);

        return view('annonces.show', ['annonce' => $annonce]);
    }

    /** UC05 : telechargement d'une piece jointe. */
    public function telecharger(Request $request, int $id)
    {
        if ($request->user() === null) {
            return redirect('/connexion');
        }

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
        if ($request->user() === null) {
            return redirect('/connexion');
        }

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
            'categories' => Categorie::auChoix(),
            'classes' => Classe::orderBy('niveau')->orderBy('nom')->get(),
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
            /* Etape 10 : plus de champ « Titre » — genere plus bas. */
            'contenu' => ['required', 'string', 'max:20000'],
            'categorie' => ['required', Rule::in(Categorie::AFFICHEES)],
            'categorie.in' => 'Catégorie non disponible : choisissez parmi les catégories proposées.',
            'action' => ['nullable', Rule::in(['brouillon', 'soumise', 'publiee'])],
            'cible_ecole' => ['nullable', 'boolean'],
            'niveaux' => ['nullable', 'array'],
            'niveaux.*' => ['integer', Rule::in([1, 2, 3])],
            'classes' => ['nullable', 'array'],
            'classes.*' => ['string', 'max:10', Rule::exists('classes', 'nom')],
            'pieces' => ['nullable', 'array'],
            'pieces.*' => ['file', 'max:10240'],
        ]);

        /* --- Construction de la cible (UC14) --- */
        /* Etape 10 : ni filiere ni « personnel » — seulement ecole, niveaux, classes. */
        $cibles = [];
        if ($request->boolean('cible_ecole')) {
            $cibles[] = ['type' => 'ecole', 'valeur' => 'toutes'];
        }
        foreach ((array) $request->input('niveaux', []) as $n) {
            $cibles[] = ['type' => 'niveau', 'valeur' => (string) (int) $n];
        }
        foreach ((array) $request->input('classes', []) as $c) {
            $cibles[] = ['type' => 'classe', 'valeur' => $c];
        }
        $cibles = array_values(array_unique($cibles, SORT_REGULAR));

        /* --- Etape 7 : l'enseignant ne cible QUE des classes --- */
        if ($utilisateur->estEnseignant()) {
            $typesHorsClasse = array_diff(array_column($cibles, 'type'), ['classe']);
            if (count($cibles) === 0 || $typesHorsClasse !== []) {
                return back()->withInput()->withErrors([
                    'cible' => 'Enseignant : choisissez uniquement des classes précises — '
                        . 'jamais toute l\'école, un niveau ou une filière.',
                ]);
            }
        }

        if (count($cibles) === 0) {
            return back()->withInput()->withErrors(['cible' => 'Choisissez au moins une cible (école, personnel, niveau, filière ou classe).']);
        }

        /* --- Seul l'administrateur peut exiger la publication directe --- */
        if (($donnees['action'] ?? null) === 'publiee' && ! $utilisateur->peutPublierDirectement()) {
            return back()->withInput()->withErrors([
                'action' => 'Votre rôle ne permet pas de publier directement : soumettez l\'annonce à validation.',
            ]);
        }

        /* --- Circuit impose par le role (etapes 5 et 6) --- */
        $categorie = $donnees['categorie'];
        $choix = $donnees['action'] ?? null;
        if ($utilisateur->estPresident()) {
            $statut = 'soumise';        // (5) president : toujours sous validation
        } elseif ($utilisateur->peutPublierDirectement()) {
            // (6) administrateur : publication directe par defaut,
            // mais il peut choisir de soumettre ou d'enregistrer en brouillon.
            $statut = in_array($choix, ['soumise', 'brouillon'], true) ? $choix : 'publiee';
        } elseif ($choix === 'brouillon') {
            $statut = 'brouillon';
        } else {
            $statut = 'soumise';        // enseignant : soumis a validation
        }

        /* --- Enregistrement --- */
        /* Etape 10 : titre genere automatiquement (premiere phrase du contenu). */
        $premiereLigne = strtok(strip_tags($donnees['contenu']), "\n");
        $titre = trim(preg_replace('/\s+/', ' ', (string) $premiereLigne));
        $titre = Str::limit($titre, 120, '…');
        if ($titre === '') {
            $titre = Categorie::libelle($categorie) . ' du ' . now()->format('d/m/Y');
        }

        $annonce = Annonce::create([
            'titre' => $titre,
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
                $titre,
                url('/annonce/' . $annonce->id)
            );
        }

        $message = match ($statut) {
            'publiee' => 'Annonce publiée immédiatement (publication directe).',
            'soumise' => 'Annonce soumise aux administrateurs pour validation.',
            default => 'Brouillon enregistré.',
        };

        return redirect('/mes-annonces')->with('succes', $message);
    }

    /** Liste des annonces de l'auteur (tous statuts) + communiques groupes (style v4). */
    public function mes(Request $request)
    {
        $u = $request->user();

        $annonces = Annonce::where('auteur_id', $u->id)
            ->with(['ciblages', 'pieces', 'valideur'])
            ->latest()
            ->get();

        return view('annonces.mes', [
            'annonces' => $annonces,
            'groupes' => Annonce::where('statut', 'publiee')->nonArchivees()->visiblesPour($u)
                ->with(['ciblages', 'pieces'])
                ->orderByDesc('publiee_le')->get()->groupBy('categorie'),
            'lus' => DB::table('annonces_lues')->where('user_id', $u->id)
                ->pluck('annonce_id')->flip(),
        ]);
    }

    /**
     * Archives : les annonces rangees restent consultables
     * sans saturer la page d'accueil.
     */
    public function archives(Request $request)
    {
        /* Visiteur sans compte : les archives contiennent des informations
           reservees aux membres connectes. */
        if ($request->user() === null) {
            return redirect('/');
        }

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
            && ($utilisateur->peutValider() || $utilisateur->id === $annonce->auteur_id);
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
}
