<h1>Liste des articles</h1>
<ul>
    @foreach ($articles as $article)
        <li>
            <a href="{{ route('articles.show', $article['id']) }}">
                {{ $article['title'] }}
                {{-- {{ $article['content'] }} --}}
            </a>
        </li>
    @endforeach
</ul>
