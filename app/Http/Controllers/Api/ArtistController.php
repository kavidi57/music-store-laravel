<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Artist;
use App\Http\Resources\ArtistResource;

class ArtistController extends Controller
{
    public function index()
    {
        $artists = Artist::paginate(10);
        return ArtistResource::collection($artists);
    }

    public function show(Artist $artist)
    {
        $artist->load('albums');
        return new ArtistResource($artist);
    }
}
