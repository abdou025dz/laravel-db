<h1>Liste des Articles</h1>

@if(session('success'))
    @{{ session('success') }}
@endif

@foreach($articles as $article)
<div>
    <h3>{{ $article->content }}</h3>
    <p><a href="{{ route('articles.show', $article->id) }}">Voir</a></p>
    <p><a href="{{ route('articles.edit', $article->id) }}">Modifier</a></p>
    <form action="{{ route('articles.destroy', $article->id) }}"
          method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit">Supprimer</button>
    </form>
</div>
@endforeach

<h1><a href="{{ route('articles.create') }}">Ajouter un article</a></h1>
