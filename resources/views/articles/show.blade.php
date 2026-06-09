<h5 class="card-title">Détails de l'article</h5>
<p class="card-text"><strong>{{ $article->title }}</strong></p>
<p class="card-text">{{ $article->content }}</p>
<p>
    Créé le : {{ $article->created_at->format('d/m/Y H:i') }}
    <br>
    Mis à jour : {{ $article->updated_at->format('d/m/Y H:i') }}
</p>

<a href="{{ route('articles.edit', $article) }}" class="btn btn-primary">
    Modifier
</a>

<form action="{{ route('articles.destroy', $article) }}"
      method="POST" class="d-inline">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger"
            onclick="return confirm('Confirmer la suppression ?')">
        Supprimer
    </button>
</form>

<a href="{{ route('articles.index') }}" class="btn btn-secondary">Retour</a>
