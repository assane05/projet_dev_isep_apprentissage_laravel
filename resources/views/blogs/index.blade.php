@extends('layout')

@section('content')
    <h1>Liste des articles de blog</h1>
    <a href="{{ route('blogs.create') }}" class="btn btn-primary mb-3">
        Ajouter un article
    </a>
    @foreach ($blogs as $blog)
        <div class="mb-3">
            <h3>
                <a href="{{ route('blogs.show', $blog) }}">
                    {{ $blog->titre }}
                </a>
            </h3>
            <p>{{ Str::limit($blog->contenu, 100) }}</p>
        </div>
        {{ $blogs->links() }}
    @endforeach
@endsection
