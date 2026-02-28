@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Liste des annonces</h1>

        <a href="{{ route('annonces.create') }}" class="btn btn-primary mb-3">Nouvelle annonce</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Image</th>
                    <th>Description</th>
                    <th>Type</th>
                    <th>Ville</th>
                    <th>Superficie (m²)</th>
                    <th>Etat</th>
                    <th>Prix (dhs)</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($annonces as $annonce)
                    <tr>
                        <td>{{ $annonce->titre }}</td>
                        <td><img src="{{ asset($annonce->image) }}" alt="photo" width="80px"></td>

                        <td>{{ $annonce->description }}</td>
                        <td>{{ $annonce->type }}</td>
                        <td>{{ $annonce->ville }}</td>
                        <td>{{ $annonce->superficie }}</td>
                        <td>{{ $annonce->neuf ? 'Neuf' : 'Ancien' }}</td>
                        <td>{{ number_format($annonce->prix, 2) }}</td>
                        <td>
                            <a href="{{ route('annonces.show', $annonce->id) }}" class="btn btn-secondary btn-sm">
                                <i class="bi bi-list"></i>
                            </a>
                            <a href="{{ route('annonces.edit', $annonce->id) }}" class="btn btn-success btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('annonces.destroy', $annonce->id) }}" method="POST"
                                style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    onclick="return confirm('Are you sure you want to delete this annonce ?');"
                                    class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection