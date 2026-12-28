@extends('layout')

@section('titre', 'Délégation')

@section('contenu')
    <h1>Désigner un délégué</h1>
    <p class="sous-titre">
        UC11 — Le représentant résident peut déléguer son droit de validation en cas d'absence.
    </p>

    <div class="carte" style="max-width:640px">
        @if($delegueActuel)
            <div class="message alerte">
                Délégation actuelle : <strong>{{ $delegueActuel->nomComplet() }}</strong>
                ({{ $delegueActuel->libelleRole() }}) peut valider en votre nom.
            </div>

            <form method="POST" action="{{ url('delegation') }}">
                @csrf
                <input type="hidden" name="action" value="retirer">
                <button class="bouton bouton-rouge" type="submit">Retirer la délégation</button>
            </form>
            <hr style="margin:18px 0;border:none;border-top:1px solid #D9D9D9">
        @else
            <div class="message alerte">Aucune délégation en cours.</div>
        @endif

        <form method="POST" action="{{ url('delegation') }}">
            @csrf
            <input type="hidden" name="action" value="deleguer">

            <label for="delegue_id">Personne à déléguer</label>
            <select id="delegue_id" name="delegue_id" required>
                <option value="">— Choisir —</option>
                @foreach($candidats as $candidat)
                    <option value="{{ $candidat->id }}"
                        @selected($delegueActuel?->id === $candidat->id)>
                        {{ $candidat->nomComplet() }} — {{ $candidat->libelleRole() }}
                    </option>
                @endforeach
            </select>
            @error('delegue_id')<div class="champ-erreur">{{ $message }}</div>@enderror

            <div style="margin-top:14px">
                <button class="bouton" type="submit">Désigner comme délégué</button>
            </div>
        </form>
    </div>

    <div class="note">
        Pendant la délégation, le délégué reçoit les annonces soumises et peut les valider ou les rejeter
        (UC09). La DAA ne valide que si elle a reçu la délégation.
    </div>
@endsection
