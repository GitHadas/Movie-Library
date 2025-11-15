<?php

namespace App\Http\Controllers;

use App\Http\Requests\FilterMovieRequest;
use App\Http\Requests\StoreMovieRequest;
use App\Http\Requests\UpdateMovieRequest;
use Illuminate\Http\JsonResponse;
use App\Enums\HttpStatusCodeEnum;
use App\Http\Requests\ImportMovieRequest;
use App\Services\MovieService;
use Symfony\Component\HttpFoundation\Response;

class MovieController extends Controller
{
    public function __construct(private MovieService $movieService) {}

    /**
     * @OA\Post(
     *     path="/api/movies",
     *     operationId="storeMovie",
     *     tags={"Movies"},
     *     summary="Store a new movie",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             required={"title"},
     *             @OA\Property(property="uuid", type="string", example="123e4567-e89b-12d3-a456-426614174000"),
     *             @OA\Property(property="title", type="string", example="Inception"),
     *             @OA\Property(property="release_date", type="string", format="date", example="2010-07-16"),
     *             @OA\Property(property="poster_url", type="string", example="https://example.com/poster.jpg"),
     *             @OA\Property(property="director", type="string", example="Christopher Nolan"),
     *             @OA\Property(property="runtime_minutes", type="integer", example=148),
     *             @OA\Property(property="actors", type="string", example="Leonardo DiCaprio, Joseph Gordon-Levitt"),
     *             @OA\Property(property="imdb_id", type="string", example="tt1375666")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Movie created successfully"
     *     ),
     *     @OA\Response(response=409, description="Movie already exists"),
     *     @OA\Response(response=500, description="Internal server error")
     * )
     */
    public function store(StoreMovieRequest $request): JsonResponse
    {
        $result = $this->movieService->store(
            title: $request->title,
            releaseDate: $request->release_date,
            posterUrl: $request->poster_url,
            director: $request->director,
            runtimeMinutes: $request->runtime_minutes,
            actors: $request->actors,
            imdbId: $request->imdb_id,
        );

        if ($result instanceof HttpStatusCodeEnum) {
            return match ($result) {
                HttpStatusCodeEnum::INTERNAL_SERVER_ERROR => response()->json(['message' => 'An error occurred while creating the movie.'], Response::HTTP_INTERNAL_SERVER_ERROR),
                HttpStatusCodeEnum::CONFLICT => response()->json(['message' => 'A movie with this IMDb ID already exists.'], Response::HTTP_CONFLICT),
                default => response()->json(['message' => 'No content.'], Response::HTTP_NO_CONTENT)
            };
        }
        return response()->json(['uuid' => $result], Response::HTTP_CREATED);
    }

    /**
     * @OA\Get(
     *     path="/api/movies",
     *     operationId="getMovies",
     *     tags={"Movies"},
     *     summary="Get list of movies",
     *     @OA\Parameter(
     *         name="search_key",
     *         in="query",
     *         description="Search term for title or director",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation"
     *     )
     * )
     */
    public function index(FilterMovieRequest $request): JsonResponse
    {
        $result = $this->movieService->index(
            searchKey: $request->query('search_key'),
            sortBy: $request->sort_by,
            sortDirection: $request->sort_direction,
        );

        if ($result instanceof HttpStatusCodeEnum) {
            return match ($result) {
                HttpStatusCodeEnum::INTERNAL_SERVER_ERROR => response()->json(['message' => 'An error occurred while fetching movies.'], Response::HTTP_INTERNAL_SERVER_ERROR),
                default => response()->json(['message' => 'No movies found.'], Response::HTTP_NO_CONTENT)
            };
        }

        return response()->json($result, Response::HTTP_OK);
    }

    /**
     * @OA\Get(
     *     path="/api/movies/{uuid}",
     *     operationId="getMovie",
     *     tags={"Movies"},
     *     summary="Get a single movie by UUID",
     *     @OA\Parameter(
     *         name="uuid",
     *         in="path",
     *         description="UUID of the movie",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(response=200, description="Movie found"),
     *     @OA\Response(response=404, description="Movie not found"),
     *     @OA\Response(response=500, description="Internal server error")
     * )
     */
    public function show(string $uuid): JsonResponse
    {
        $result = $this->movieService->show(uuid: $uuid);

        if ($result instanceof HttpStatusCodeEnum) {
            return match ($result) {
                HttpStatusCodeEnum::INTERNAL_SERVER_ERROR => response()->json(['message' => 'An error occurred while fetching the movie.'], Response::HTTP_INTERNAL_SERVER_ERROR),
                default => response()->json(['message' => 'Movie not found.'], Response::HTTP_NOT_FOUND)
            };
        }

        return response()->json($result, Response::HTTP_OK);
    }

    /**
     * @OA\Put(
     *     path="/api/movies/{uuid}",
     *     operationId="updateMovie",
     *     tags={"Movies"},
     *     summary="Update a movie by UUID",
     *     @OA\Parameter(
     *         name="uuid",
     *         in="path",
     *         description="UUID of the movie",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             required={"title"},
     *             @OA\Property(property="title", type="string", example="Inception"),
     *             @OA\Property(property="release_date", type="string", format="date", example="2010-07-16"),
     *             @OA\Property(property="poster_url", type="string", example="https://example.com/poster.jpg"),
     *             @OA\Property(property="director", type="string", example="Christopher Nolan"),
     *             @OA\Property(property="runtime_minutes", type="integer", example=148),
     *             @OA\Property(property="actors", type="string", example="Leonardo DiCaprio, Joseph Gordon-Levitt"),
     *             @OA\Property(property="imdb_id", type="string", example="tt1375666")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Movie updated successfully"),
     *     @OA\Response(response=404, description="Movie not found"),
     *     @OA\Response(response=500, description="Internal server error")
     * )
     */
    public function update(UpdateMovieRequest $request, string $uuid): JsonResponse
    {
        $result = $this->movieService->update(
            uuid: $uuid,
            title: $request->title,
            releaseDate: $request->release_date,
            posterUrl: $request->poster_url,
            director: $request->director,
            runtimeMinutes: $request->runtime_minutes,
            actors: $request->actors,
            imdbId: $request->imdb_id,
        );

        return match ($result) {
            HttpStatusCodeEnum::NOT_FOUND => response()->json(['message' => 'Movie not found.'], Response::HTTP_NOT_FOUND),
            HttpStatusCodeEnum::INTERNAL_SERVER_ERROR => response()->json(['message' => 'An error occurred while updating the movie.'], Response::HTTP_INTERNAL_SERVER_ERROR),
            HttpStatusCodeEnum::OK => response()->json(['message' => 'Movie updated successfully.'], Response::HTTP_OK),
            default => response()->json(['message' => 'No content.'], Response::HTTP_NO_CONTENT),
        };
    }

    /**
     * @OA\Delete(
     *     path="/api/movies/{uuid}",
     *     operationId="deleteMovie",
     *     tags={"Movies"},
     *     summary="Delete a movie by UUID",
     *     @OA\Parameter(
     *         name="uuid",
     *         in="path",
     *         description="UUID of the movie",
     *         required=true,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(response=200, description="Movie deleted successfully"),
     *     @OA\Response(response=404, description="Movie not found"),
     *     @OA\Response(response=500, description="Internal server error")
     * )
     */
    public function destroy(string $uuid): JsonResponse
    {
        $status = $this->movieService->destroy(uuid: $uuid);

        return match ($status) {
            HttpStatusCodeEnum::NOT_FOUND => response()->json(['message' => 'Movie not found.'], Response::HTTP_NOT_FOUND),
            HttpStatusCodeEnum::OK => response()->json(['message' => 'Movie deleted successfully.'], Response::HTTP_OK),
            default => response()->json(['message' => 'An error occurred while deleting the movie.'], Response::HTTP_INTERNAL_SERVER_ERROR)
        };
    }

    /**
     * @OA\Post(
     *     path="/api/movies/import",
     *     operationId="importMovie",
     *     tags={"Movies"},
     *     summary="Import movie data from OMDb",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"query"},
     *             @OA\Property(property="query", type="string", example="Inception")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Movie imported successfully"),
     *     @OA\Response(response=400, description="Bad request / missing API key"),
     *     @OA\Response(response=404, description="Movie not found in OMDb"),
     *     @OA\Response(response=500, description="Internal server error")
     * )
     */
    public function import(ImportMovieRequest $request): JsonResponse
    {
        $result = $this->movieService->import(query: $request->input('query'));

        if ($result instanceof HttpStatusCodeEnum) {
            return match ($result) {
                HttpStatusCodeEnum::NOT_FOUND => response()->json(['message' => 'Movie not found in OMDb database.'], Response::HTTP_NOT_FOUND),
                HttpStatusCodeEnum::INTERNAL_SERVER_ERROR => response()->json(['message' => 'Error fetching data from OMDb API.'], Response::HTTP_INTERNAL_SERVER_ERROR),
                HttpStatusCodeEnum::BAD_REQUEST => response()->json(['message' => 'OMDb API key is missing or request is invalid.'], Response::HTTP_BAD_REQUEST),
                default => response()->json(['message' => 'No content.'], Response::HTTP_NO_CONTENT),
            };
        }

        return response()->json($result, Response::HTTP_OK);
    }
}
