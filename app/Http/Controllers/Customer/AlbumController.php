<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Artist;
use App\Models\Genre;
use Illuminate\Http\Request;

class AlbumController extends Controller
{
    public function index(Request $request)
    {
        $query = Album::with('artist');

        // Search by Title or Artist Name
        if ($request->has('search') && $request->search != '') {
            $searchTerm = $request->search;
            $query->where('title', 'like', '%' . $searchTerm . '%');
        }

        // Filter by Artist
        if ($request->has('artist_id') && $request->artist_id != '') {
            $query->where('artist_id', $request->artist_id);
        }

        // Filter by Genre (using new relationship)
        if ($request->has('genre_id') && $request->genre_id != '') {
            $query->whereHas('genres', function ($q) use ($request) {
                $q->where('genres.id', $request->genre_id);
            });
        }

        // Filter by Price (Max Price)
        if ($request->has('max_price') && $request->max_price != '') {
            $query->where('price', '<=', $request->max_price);
        }

        // Sort by Release Date
        if ($request->has('sort') && $request->sort == 'oldest') {
            $query->orderBy('release_date', 'asc');
        } else {
            $query->orderBy('release_date', 'desc'); // Default new to old
        }

        $albums = $query->paginate(12);
        $artists = Artist::all();
        $genres = Genre::all();

        return view('customer.albums.index', compact('albums', 'artists', 'genres'));
    }

    public function show(Album $album)
    {
        $album->load('artist', 'genres');
        return view('customer.albums.show', compact('album'));
    }
}
