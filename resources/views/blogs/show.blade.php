@extends('layout')

@section('content')
    <h1>{{ $blog->auteur }}</h1>
    <b>{{ $blog->titre }}</b>
    <p>{{ $blog->contenu }}</p>
    <a href="{{ route('blogs.edit', $blog) }}" class="btn btn-warning">
        modifier
    </a>
    <form method="POST" action="{{ route('blogs.destroy', $blog) }}">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger">supprimer</button>
    </form>
    <br>
    <a href="{{ route('blogs.index') }}">retour</a>
@endsection
