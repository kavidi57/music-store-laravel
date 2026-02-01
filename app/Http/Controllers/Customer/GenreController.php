<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    public function index()
    {
        $genres = Genre::withCount('albums')->get();
        return view('customer.genres.index', compact('genres'));
    }

    public function show(Genre $genre)
    {
        $genre->load('albums.artist');
        return view('customer.genres.show', compact('genre'));
    }
}
