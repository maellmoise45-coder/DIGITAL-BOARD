@extends('layout')

@section('titre', 'Notifications')

@section('contenu')
    <h1>Notifications</h1>
    <p class="sous-titre">
        {{ $nonLues }} communiqué(s) non lu(s) sur {{ $annonces->count() }} affiché(s).
    </p>

    {{-- Etape 11 : preference — activer / desactiver a volonte --}}
    <div class="carte" style="display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap">
        <div>
            <strong>Notifications</strong>
            <div class="petit">
                @if($actives)
                    Activées : nouvelles annonces et changements de statut.
                @else
                    Désactivées : aucun envoi. Vous pouvez les réactiver quand vous voulez.
                @endif
            </div>
        </div>
        <form method="POST" action="{{ url('notifications/preference') }}">
            @csrf
            <input type="hidden" name="actives" value="{{ $actives ? 0 : 1 }}">
            <button type="submit" class="bouton {{ $actives ? 'bouton-rouge' : 'bouton-vert' }} bouton-petit">
                {{ $actives ? 'Désactiver' : 'Activer' }}
            </button>
        </form>
    </div>

    @if($annonces->isEmpty())
        <div class="carte"><p>Aucun communiqué pour le moment.</p></div>
    @else
        <div class="carte" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
            <p style="margin:0">
                <span class="badge-vert">{{ $nonLues }}</span>
                en vert : les communiqués que vous n'avez pas encore ouverts.
            </p>
            @if($nonLues > 0)
                <form method="POST" action="{{ url('notifications/tout-lu') }}">
                    @csrf
                    <button type="submit" class="bouton bouton-secondaire bouton-petit">Tout marquer comme lu</button>
                </form>
            @endif
        </div>

        <div class="scroll-x"><table>
            <thead>
                <tr>
                    <th style="width:34px"></th>
                    <th>Communiqué</th>
                    <th>Catégorie</th>
                    <th>Publié le</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($annonces as $annonce)
                    @php($estLue = $lues->contains($annonce->id))
                    <tr style="{{ $estLue ? '' : 'background:#f2fbf3' }}">
                        <td style="text-align:center">
                            @unless($estLue)
                                <span class="badge-vert" title="Non lu">●</span>
                            @endunless
                        </td>
                        <td>
                            <a href="{{ url('annonce/' . $annonce->id) }}">{{ $annonce->titre }}</a>
                            <div class="petit">
                                {{ $annonce->auteur ? $annonce->auteur->libelleRole() : 'Anonyme' }}
                            </div>
                        </td>
                        <td>{{ $annonce->libelleCategorie() }}</td>
                        <td class="petit">{{ $annonce->publiee_le?->format('d/m/Y H:i') }}</td>
                        <td>
                            @if($estLue)
                                <span class="petit">Lu ✓</span>
                            @else
                                <form method="POST" action="{{ url('notifications/' . $annonce->id . '/lue') }}" style="display:inline">
                                    @csrf
                                    <button type="submit" class="bouton bouton-petit">Marquer lu et ouvrir</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table></div>
    @endif
@endsection
