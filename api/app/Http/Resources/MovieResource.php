<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MovieResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'uuid' => $this->uuid,
            'title' => $this->title,
            'release_date' => $this->release_date,
            'poster_url' => $this->poster_url,
            'director' => $this->director,
            'runtime_minutes' => $this->runtime_minutes,
            'actors' => $this->actors,
            'imdb_id' => $this->imdb_id,
        ];
    }
}
