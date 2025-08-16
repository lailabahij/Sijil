@extends("templates.master")

@section("titre", "Liste des annonces")

@section("contenu")

<br>
@if(session()->has("success"))
<div class="alert alert-success">
    {{session("success")}}
</div>
@endif



 <!-- Formulaire de recherche -->
 <form action="{{ route('sijils.index') }}" method="get" class="d-flex mb-3">
    <input type="text" name="query" class="form-control" placeholder="Rechercher..." value="{{ request('query') }}">
    <button type="submit" class="btn btn-primary ml-2">Rechercher</button>
</form>

<!-- Bouton pour retourner à la page d'accueil -->
<a href="{{ route('home') }}" class="btn btn-secondary mb-3">Retour à l'accueil</a>

<!-- Affichage des résultats -->
@isset($annonces)
    <table class="table">
        <tr>
            <th>#</th>
            <th>Titre</th>
            <th>Description</th>
            <th>Type</th>
            <th>Ville</th>
            <th>Superficie (m<sup>2</sup>)</th>
            <th>Etat</th>
            <th>Prix</th>
            <th>Action</th>
        </tr>
        @foreach($annonces as $annonce)
        <tr>
            <td>{{ $annonce->id }}</td>
            <td>{{ $annonce->titre }}</td>
            <td>{{ $annonce->description }}</td>
            <td>{{ $annonce->type }}</td>
            <td>{{ $annonce->ville }}</td>
            <td>{{ $annonce->superficie }}</td>
            <td>{{ $annonce->neuf ? "Neuf" : "Ancien" }}</td>
            <td>{{ $annonce->prix }}</td>
            <td>
                <form action="{{ route('annonces.destroy', $annonce->id )}}" method="post">
                    @csrf
                    @method("DELETE")
                    <button type="submit" style="border:none; background-color:transparent"
                    onclick="return confirm('Voulez-vous supprimer l\'annonce : {{ $annonce->titre }}?')"
                    ><i class="bi bi-trash" style='color:brown'></i></button>
                </form>
                <a href="{{ route('annonces.show', $annonce->id ) }}"><i class="bi bi-eye" style='color:blue'></i></a>
                <a href="{{ route('annonces.edit', $annonce->id ) }}"><i class="bi bi-pencil" style='color:green'></i></a>
            </td>
        </tr>
        @endforeach
    </table>
@else
    <h1>Aucune annonce trouvée</h1>
@endisset

@endsection
