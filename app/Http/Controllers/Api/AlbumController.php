<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Album;
use App\Http\Resources\AlbumResource;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Album::with(['artist', 'genres'])->paginate(10);
        return AlbumResource::collection($albums);
    }

    public function show(Album $album)
    {
        $album->load(['artist', 'genres']);
        return new AlbumResource($album);
    }
}
