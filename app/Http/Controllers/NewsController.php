<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function category(Category $category)
    {
        $articles = $category->articles()->published()->latest('published_at')->paginate(12);
        return view('categories.show', compact('category', 'articles'));
    }

    public function article(Article $article)
    {
        // Increment views
        $article->increment('views');
        
        $relatedArticles = Article::published()
            ->where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->latest('published_at')
            ->limit(4)
            ->get();

        return view('articles.show', compact('article', 'relatedArticles'));
    }
}
