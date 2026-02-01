<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AlbumResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'artist' => new ArtistResource($this->whenLoaded('artist')),
            'genres' => GenreResource::collection($this->whenLoaded('genres')),
            'description' => $this->description,
            'price' => (float) $this->price,
            'cover_image' => $this->cover_image ? asset($this->cover_image) : null,
            'release_date' => $this->release_date,
        ];
    }
}
