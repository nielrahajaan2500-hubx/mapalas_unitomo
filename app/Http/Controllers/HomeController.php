<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Article;
use App\Models\Gallery;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $galleries = Gallery::where('is_featured', true)->latest()->take(6)->get();
        if ($galleries->isEmpty()) {
            $galleries = Gallery::latest()->take(6)->get();
        }

        $agendas = Agenda::orderBy('start_date')->take(4)->get();
        $articles = Article::latest('published_at')->take(3)->get();

        return view('pages.home', compact('galleries', 'agendas', 'articles'));
    }
}
