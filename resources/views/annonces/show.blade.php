<!-- resources/views/stagiaires/show.blade.php -->

<h1>Détails du Stagiaire</h1>

<p><strong>titre :</strong> {{ $annonce->nom }}</p>
<p><strong>image :</strong> {{ $annonce->prenom }}</p>
<p><strong>Description :</strong> {{ $annonce->email }}</p>

<a href="{{ route('annonces.index') }}">Retour à la liste</a>
<a href="{{ route('annonces.edit', $stagiaire->id) }}">Modifier</a>