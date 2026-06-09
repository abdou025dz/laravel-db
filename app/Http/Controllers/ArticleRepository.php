<?php

namespace App\Http\Controllers;

use App\Models\Article;

class ArticleRepository implements ArticleRepositoryInterface {
    public function all() {
        return Article::latest()->get();
    }
}
