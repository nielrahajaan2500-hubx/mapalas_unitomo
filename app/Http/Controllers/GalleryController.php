<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');
        $query = Gallery::query();

        if ($category && in_array($category, ['alam', 'seni', 'organisasi', 'diksar'])) {
            $query->where('category', $category);
        }

        $galleries = $query->latest()->paginate(12)->withQueryString();

        return view('pages.gallery', compact('galleries', 'category'));
    }
}
