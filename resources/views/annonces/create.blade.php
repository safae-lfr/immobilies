@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h2>Nouvelle annonce</h2>

        {{-- Messages flash --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Affichage des erreurs de validation --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Formulaire enctype="multipart/form-data" --}}
        <form action="{{ route('annonces.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="titre" class="form-label">Titre</label>
                <input type="text" name="titre" id="titre" class="form-control" value="{{ old('titre') }}" required>
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">Image</label>
                <input type="file" name="image" id="image" class="form-control">
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea name="description" id="description" rows="4" class="form-control"
                    required>{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label for="type" class="form-label">Type</label>
                <select name="type" id="type" class="form-select">
                    <option value="Appartement" {{ old('type') == 'Appartement' ? 'selected' : '' }}>Appartement</option>
                    <option value="Maison" {{ old('type') == 'Maison' ? 'selected' : '' }}>Maison</option>
                    <option value="Studio" {{ old('type') == 'Studio' ? 'selected' : '' }}>Studio</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="ville" class="form-label">Ville</label>
                <input type="text" name="ville" id="ville" class="form-control" value="{{ old('ville') }}" required>
            </div>

            <div class="mb-3">
                <label for="superficie" class="form-label">Superficie</label>
                <div class="input-group">
                    <input type="number" name="superficie" id="superficie" class="form-control"
                        value="{{ old('superficie') }}" required>
                    <span class="input-group-text">m²</span>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Etat</label>
                <div>
                    <div class="form-check form-check-inline">
                        <input type="radio" name="etat" id="neuf" value="Neuf" class="form-check-input" {{ old('etat') == 'Neuf' ? 'checked' : '' }} required>
                        <label class="form-check-label" for="neuf">Neuf</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="radio" name="etat" id="ancien" value="Ancien" class="form-check-input" {{ old('etat') == 'Ancien' ? 'checked' : '' }} required>
                        <label class="form-check-label" for="ancien">Ancien</label>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="prix" class="form-label">Prix</label>
                <div class="input-group">
                    <input type="number" name="prix" id="prix" class="form-control" value="{{ old('prix') }}" required>
                    <span class="input-group-text">dhs</span>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Ajouter</button>
        </form>
    </div>
@endsection