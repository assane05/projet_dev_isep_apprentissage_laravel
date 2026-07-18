<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(){
        $articles = [
        [
            'id' => 1,
            'title' => 'Diewrine',
            'content' => 'je suis un article de bloc'
        ],
        [
            'id' => 2,'title' => 'Dev Un','content' => 'je suis un developpeur web et mobile'
        ],
        [
            'id' => 3,'title' => 'Modou Ndiaye','content' => 'je suis entrain de manger du chocloat'
        ],
    ];
        return view('articles.index', ['articles' => $articles]);
    }

    public function show($id){
        $articles = [
        1 => ['title' => 'Bienvenue sur le blog', 'content' => 'Ceci est le premier article.'],
        2 => ['title' => 'Laravel est puissant', 'content' => 'Découvrez les fonctionnalités de Laravel.'],
        3 => ['title' => 'Laravel est puissant', 'content' => 'Découvrez les fonctionnalités de Laravel.'],
    ];

    $article = $articles[$id] ?? null;
    if(!$article){
        abort(404);
    }

        return view('articles.show', ['article' => $article]);
    }
}