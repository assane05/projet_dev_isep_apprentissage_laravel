@extends('layout')

@section('content')
    <h1>Modifier un article</h1>
    <form method="POST" action="{{ route('blogs.update', $blog) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="auteur" class="form-label">auteur</label>
            <input type="text" name="auteur" class="form-control" value="{{ old('auteur', $blog->auteur) }}">
        </div>

        <div class="mb-3">
            <label for="titre" class="form-label">titre</label>
            <input type="text" name="titre" class="form-control" value="{{ old('titre', $blog->titre) }}">
        </div>

        <div class="mb-3">
            <label for="contenu" class="form-label">Contenu</label>
            <textarea name="contenu" class="form-control" rows="5">
                {{ old('contenu', $blog->contenu) }}
            </textarea>
        </div>
        <button type="submit" class="btn btn-success">Mettre à jour</button>
        <a href="{{ route('blogs.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
@endsection
