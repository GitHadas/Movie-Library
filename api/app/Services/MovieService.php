<?php

namespace App\Services;

use App\Enums\HttpStatusCodeEnum;
use App\Http\Resources\MovieListResource;
use App\Http\Resources\MovieResource;
use App\Models\Movie;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class MovieService
{
    const PER_PAGE = 12;

    public function store(
        string $title,
        ?string $releaseDate = null,
        ?string $posterUrl = null,
        ?string $director = null,
        ?int $runtimeMinutes = null,
        ?string $actors = null,
        ?string $imdbId = null
    ): HttpStatusCodeEnum|string {

        try {
            $movieData = [
                'title' => $title,
                'release_date' => $releaseDate,
                'poster_url' => $posterUrl,
                'director' => $director,
                'runtime_minutes' => $runtimeMinutes,
                'actors' => $actors,
                'imdb_id' => $imdbId,
            ];

            return Movie::create($movieData)->uuid;
        } catch (\Exception $e) {
            Log::error('MovieService store error: ' . $e->getMessage());
            return HttpStatusCodeEnum::INTERNAL_SERVER_ERROR;
        }
    }

    public function index(
        ?string $searchKey = null,
        ?string $sortBy = null,
        ?string $sortDirection = null
    ): HttpStatusCodeEnum|MovieListResource {
        try {
            $query = Movie::query();

            if (!empty($searchKey)) {
                $query->where(function ($q) use ($searchKey) {
                    $q->orWhere('title', 'like', "%{$searchKey}%")
                        ->orWhere('director', 'like', "%{$searchKey}%");
                });
            }

            $sortBy ??= 'title';
            $sortDirection ??= 'asc';

            $movies = $query->orderBy($sortBy, $sortDirection)
                ->paginate(self::PER_PAGE);

            return new MovieListResource($movies);
        } catch (\Exception $e) {
            Log::error('MovieService index error: ' . $e->getMessage());
            return HttpStatusCodeEnum::INTERNAL_SERVER_ERROR;
        }
    }

    public function show(string $uuid): HttpStatusCodeEnum|MovieResource
    {
        try {
            $movie = Movie::where('uuid', $uuid)->firstOrFail();

            return new MovieResource($movie);
        } catch (ModelNotFoundException $e) {
            return HttpStatusCodeEnum::NOT_FOUND;
        } catch (\Exception $e) {
            Log::error('MovieService show error: ' . $e->getMessage());
            return HttpStatusCodeEnum::INTERNAL_SERVER_ERROR;
        }
    }

    public function update(
        string $uuid,
        string $title,
        ?string $releaseDate = null,
        ?string $posterUrl = null,
        ?string $director = null,
        ?int $runtimeMinutes = null,
        ?string $actors = null,
        ?string $imdbId = null
    ): HttpStatusCodeEnum {

        try {
            $movie = Movie::where('uuid', $uuid)->firstOrFail();

            $data = array_filter([
                'title' => $title,
                'release_date' => $releaseDate,
                'poster_url' => $posterUrl,
                'director' => $director,
                'runtime_minutes' => $runtimeMinutes,
                'actors' => $actors,
                'imdb_id' => $imdbId,
            ], fn($value) => $value !== null);

            if (!empty($data)) {
                $movie->update($data);
            }

            return HttpStatusCodeEnum::OK;
        } catch (ModelNotFoundException $e) {
            return HttpStatusCodeEnum::NOT_FOUND;
        } catch (\Exception $e) {
            Log::error('MovieService update error: ' . $e->getMessage());
            return HttpStatusCodeEnum::INTERNAL_SERVER_ERROR;
        }
    }

    public function destroy(string $uuid): HttpStatusCodeEnum
    {
        try {
            $movie = Movie::where('uuid', $uuid)->firstOrFail();
            $movie->delete();

            return HttpStatusCodeEnum::OK;
        } catch (ModelNotFoundException $e) {
            return HttpStatusCodeEnum::NOT_FOUND;
        } catch (\Exception $e) {
            Log::error('MovieService destroy error: ' . $e->getMessage());
            return HttpStatusCodeEnum::INTERNAL_SERVER_ERROR;
        }
    }

    public function import(string $query): HttpStatusCodeEnum|array
    {
        try {
            $apiKey = config('services.omdb.key');
            $baseUrl = config('services.omdb.base_url');

            if (!$apiKey || !$baseUrl) {
                return HttpStatusCodeEnum::BAD_REQUEST;
            }

            $params = ['apikey' => $apiKey];

            if (preg_match('/^tt\d+$/', $query)) {
                $params['i'] = $query;
            } else {
                $params['t'] = $query;
            }

            $resp = Http::get($baseUrl, $params);

            if (!$resp->ok()) {
                return HttpStatusCodeEnum::INTERNAL_SERVER_ERROR;
            }

            $data = $resp->json();

            if (isset($data['Error'])) {
                return HttpStatusCodeEnum::NOT_FOUND;
            }

            $movieData = [
                'title' => $data['Title'] ?? null,
                'release_date' => isset($data['Released']) && $data['Released'] !== 'N/A'
                    ? date('Y-m-d', strtotime($data['Released'])) : null,
                'poster_url' => ($data['Poster'] ?? null) !== 'N/A' ? $data['Poster'] : null,
                'director' => ($data['Director'] ?? null) !== 'N/A' ? $data['Director'] : null,
                'runtime_minutes' => isset($data['Runtime']) && preg_match('/(\d+)/', $data['Runtime'], $m)
                    ? (int) $m[1] : null,
                'actors' => ($data['Actors'] ?? null) !== 'N/A' ? $data['Actors'] : null,
                'imdb_id' => $data['imdbID'] ?? null,
            ];

            return $movieData;
        } catch (\Exception $e) {
            Log::error('MovieService import error: ' . $e->getMessage());
            return HttpStatusCodeEnum::INTERNAL_SERVER_ERROR;
        }
    }
}
