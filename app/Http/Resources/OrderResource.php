<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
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
            'user' => $this->whenLoaded('user', function () {
                return $this->user->name;
            }),
            'total' => (float) $this->total,
            'status' => $this->status,
            'items' => $this->whenLoaded('items', function() {
                return $this->items->map(function($item) {
                     return [
                         'album_title' => $item->album ? $item->album->title : 'Unknown Album',
                         'quantity' => $item->quantity,
                         'price' => (float) $item->price,
                         'subtotal' => $item->quantity * $item->price,
                     ];
                });
            }),
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
