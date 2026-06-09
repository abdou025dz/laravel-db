<h1>Modifier un article</h1>
<form action="{{ route('articles.update', $article->id) }}" method="POST">
    @csrf
    @method('PUT')
    <input type="text" name="title" value="{{ $article->title }}">
    <textarea name="content">{{ $article->content }}</textarea>
    <button type="submit">Modifier</button>
</form>
