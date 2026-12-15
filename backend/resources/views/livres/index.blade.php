<h1>Liste des Livres</h1>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<a href="{{ route('livres.create') }}">Ajouter un Livre</a>

<table border="1">
    <tr>
        <th>Titre</th>
        <th>Auteur</th>
        <th>Prix</th>
        <th>Quantité</th>
    </tr>
    @foreach($livres as $livre)
    <tr>
        <td>{{ $livre->titre }}</td>
        <td>{{ $livre->auteur }}</td>
        <td>{{ $livre->prix }} DH</td>
        <td>{{ $livre->quantite }}</td>
    </tr>
    @endforeach
</table>