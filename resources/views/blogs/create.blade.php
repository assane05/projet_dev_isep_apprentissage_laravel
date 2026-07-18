@extends('layout')

@section('content')
    <h1>Creer un article</h1>
    <form method="POST" action="{{ route('blogs.store') }}">
        @csrf
        <input type="text" name="auteur" class="form-control mb-2" placeholder="auteur">
        <input type="text" name="titre" class="form-control mb-2" placeholder="titre">
        <textarea name="contenu" class="form-control mb-2" placeholder="contenu">
        </textarea>
        <button class="btn btn-success">Ajouter</button>
    </form>
@endsection
