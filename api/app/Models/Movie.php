<?php

namespace App\Models;

use App\Models\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    /** @use HasFactory<\Database\Factories\MovieFactory> */
    use HasFactory, HasUuid;

    protected $fillable = [
        'uuid',
        'title',
        'release_date',
        'poster_url',
        'director',
        'runtime_minutes',
        'actors',
        'imdb_id',
    ];
}
