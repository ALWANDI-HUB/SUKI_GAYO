<?php

namespace App\Http\Controllers;

use App\Models\Article;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::published()
            ->latest()
            ->paginate(9);

        $categories = Article::published()
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category');

        return view('public.articles.index', compact('articles', 'categories'));
    }

    public function show(string $slug)
    {
        $article = Article::published()
            ->with('images')
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedArticles = Article::published()
            ->where('id', '!=', $article->id)
            ->latest()
            ->limit(3)
            ->get();

        return view('public.articles.show', compact('article', 'relatedArticles'));
    }
}
