<h1>Ajouter un Livre</h1>

<form action="{{ route('livres.store') }}" method="POST">
    @csrf
    <label>Titre:</label><br>
    <input type="text" name="titre" required><br><br>

    <label>Auteur:</label><br>
    <input type="text" name="auteur" required><br><br>

    <label>Prix:</label><br>
    <input type="number" step="0.01" name="prix" required><br><br>

    <label>Quantité:</label><br>
    <input type="number" name="quantite" required><br><br>

    <button type="submit">Ajouter</button>
</form>

<a href="{{ route('livres.index') }}">Retour à la liste</a>