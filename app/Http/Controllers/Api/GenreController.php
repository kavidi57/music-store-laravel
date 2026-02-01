<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Genre;
use App\Http\Resources\GenreResource;

class GenreController extends Controller
{
    public function index()
    {
        $genres = Genre::all();
        return GenreResource::collection($genres);
    }

    public function show(Genre $genre)
    {
        return new GenreResource($genre);
    }
}
