<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class DivisionController extends Controller
{
    public function nature()
    {
        $galleries = Gallery::where('category', 'alam')->latest()->take(6)->get();
        return view('pages.nature', compact('galleries'));
    }

    public function artOrg()
    {
        $galleries = Gallery::whereIn('category', ['seni', 'organisasi'])->latest()->take(6)->get();
        return view('pages.art_org', compact('galleries'));
    }
}
