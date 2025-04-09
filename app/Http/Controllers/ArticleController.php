<?php

namespace App\Http\Controllers;

use App\Http\Controller\Controller;
use App\Models\Article;
use Illuminate\Http\Request;


class ArticleController extends Controller
{
    //
    public function index()
    {
        $articles = Article::latest()->get();

        return view('dashboard.article.index', compact('articles'));
    }

    public function create()
    {
        return view('dashboard.article.create');
    }

    public function store (Request $request)
    {
        $user = Auth::user();

        $validateData = $request->validate([
            'title' => 'required|string',
            'content' => 'required|string'
        ]);

        $validateData['user_id'] = $user->user_id;

        Article::create($validateData);
        return redirect()->route('dashboard.article.index')->with('success', 'article berhasil ditambahkan');

    }

    public function show(Article $article)
    {
        return view('dashboard.article.show', compact('article'));
    }

    public function edit(Article $article)
    {
        return view('dashboard.article.edit', compact('article'));
    }

    public function update(request $request, Article $article)
    {
        $validateData = $request->validate([
            'title' => 'required|string',
            'content' => 'required|string'
        ]);

        $article->update($validateData);

        return redirect()->route('dashboard.article.index')->with('success', 'Article Berhasil Diperbarui.');
    }

    public function destroy(Article $article)
    {
        $article->delete();

        return redirect()->route('dashboard.article.index')->with('Success', 'Article Berhasil Dihapus');
    }
}
