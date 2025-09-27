<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();

        if (!$user->membershipType) {
            return redirect()->route('membership.select');
        }

        $articles = Article::published();

        if (!$user->membershipType->hasUnlimitedAccess()) {
            $articles = $articles->take($user->membershipType->max_articles);
        }

        $articles = $articles->get();

        return view('articles.index', compact('articles'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Article $article)
    {
        if (!$article->is_published) {
            abort(404);
        }

        return view('articles.show', compact('article'));
    }
}
