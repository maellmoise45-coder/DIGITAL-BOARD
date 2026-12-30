@extends('layout')

@section('titre', 'Comptes et rôles')

@section('contenu')
    <h1>Comptes et rôles</h1>
    <p class="sous-titre">UC13 — Créer, activer, changer le rôle, régénérer un code, réinitialiser un mot de passe.</p>

    <div class="carte">
        <form method="GET" action="{{ url('admin/comptes') }}">
            <div class="ligne">
                <div>
                    <label for="recherche">Rechercher</label>
                    <input type="text" id="recherche" name="recherche"
                           value="{{ $filtres['recherche'] ?? '' }}" placeholder="matricule, nom, e-mail…">
                </div>
                <div>
                    <label for="role">Rôle</label>
                    <select id="role" name="role">
                        <option value="">Tous les rôles</option>
                        @foreach($roles as $cle => $libelle)
                            <option value="{{ $cle }}" @selected(($filtres['role'] ?? '') === $cle)>{{ $libelle }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="align-self:flex-end">
                    <button class="bouton" type="submit">Filtrer</button>
                    <a class="bouton bouton-secondaire" href="{{ url('admin/comptes') }}">Réinitialiser</a>
                </div>
            </div>
        </form>
    </div>

    <div class="scroll-x"><table>
        <thead>
            <tr>
                <th>Matricule</th><th>Nom</th><th>E-mail</th><th>Code envoyé</th>
                <th>Classe</th><th>Rôle</th><th>État</th><th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($utilisateurs as $utilisateur)
                <tr>
                    <td>{{ $utilisateur->matricule }}</td>
                    <td>{{ $utilisateur->nomComplet() }}</td>
                    <td>{{ $utilisateur->email }}</td>
                    <td>
                        @if($utilisateur->actif)
                            <span class="etiquette et-publiee">compte activé</span>
                        @elseif($utilisateur->code_activation && $utilisateur->code_expire_le && !$utilisateur->code_expire_le->isPast())
                            <span class="etiquette et-soumise">valide jusqu'à {{ $utilisateur->code_expire_le->format('H:i') }}</span>
                        @else
                            <span class="etiquette">aucun code en cours</span>
                        @endif
                    </td>
                    <td>{{ $utilisateur->classe?->nom ?? '—' }}</td>
                    <td>
                        <form method="POST" action="{{ url('admin/comptes/') . '/' . ($utilisateur->id) }}" style="display:flex;gap:5px">
                            @csrf
                            <input type="hidden" name="action" value="role">
                            <select name="role" style="width:auto;padding:3px">
                                @foreach($roles as $cle => $libelle)
                                    <option value="{{ $cle }}" @selected($utilisateur->role === $cle)>{{ $libelle }}</option>
                                @endforeach
                            </select>
                            <button class="bouton bouton-petit" type="submit">OK</button>
                        </form>
                    </td>
                    <td>
                        @if($utilisateur->actif)
                            <span class="etiquette et-publiee">Actif</span>
                        @else
                            <span class="etiquette et-rejettee">Inactif</span>
                        @endif
                    </td>
                    <td class="petit">
                        <form method="POST" action="{{ url('admin/comptes/') . '/' . ($utilisateur->id) }}" style="display:inline">
                            @csrf
                            <input type="hidden" name="action" value="activation">
                            <button class="bouton bouton-petit {{ $utilisateur->actif ? 'bouton-rouge' : 'bouton-vert' }}" type="submit">
                                {{ $utilisateur->actif ? 'Désactiver' : 'Activer' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ url('admin/comptes/') . '/' . ($utilisateur->id) }}" style="display:inline">
                            @csrf
                            <input type="hidden" name="action" value="code">
                            <button class="bouton bouton-secondaire bouton-petit" type="submit">Nouveau code</button>
                        </form>
                        <form method="POST" action="{{ url('admin/comptes/') . '/' . ($utilisateur->id) }}"
                              style="display:inline-flex;gap:4px;align-items:center;margin-top:4px">
                            @csrf
                            <input type="hidden" name="action" value="motdepasse">
                            <input type="text" name="password" placeholder="nouveau mdp" minlength="8"
                                   style="width:110px;padding:3px">
                            <button class="bouton bouton-secondaire bouton-petit" type="submit">Réinit.</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table></div>

    <div class="pagination">
        {{ $utilisateurs->links() }}
    </div>

    <div class="note">
        <strong>Rôles du système (5 rôles) :</strong>
        super administrateur, président des étudiants, administrateur, enseignant, étudiant.
        L'ancien représentant, ses délégués, le DAA et les responsables de niveau
        sont réunis dans le rôle « administrateur ».
    </div>
@endsection
