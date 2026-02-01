<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use Illuminate\Http\Request;

class ArtistController extends Controller
{
    public function index()
    {
        $artists = Artist::withCount('albums')->get();
        return view('customer.artists.index', compact('artists'));
    }

    public function show(Artist $artist)
    {
        $artist->load('albums');
        return view('customer.artists.show', compact('artist'));
    }
}
