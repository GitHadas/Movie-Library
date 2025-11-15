<?php

namespace App\Http\Requests;

use App\Enums\HttpStatusCodeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Models\Movie;

class UpdateMovieRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $uuid = $this->route('uuid');
        $movieId = Movie::where('uuid', $uuid)->value('id');

        return [
            'title' => 'required|string|max:255',
            'release_date' => 'nullable|date',
            'poster_url' => 'nullable|url',
            'director' => 'nullable|string|max:255',
            'runtime_minutes' => 'nullable|integer|min:0',
            'actors' => 'nullable|string',

            'imdb_id' => [
                'nullable',
                'string',
                Rule::unique('movies', 'imdb_id')->ignore($movieId),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Title is required.',
            'title.string' => 'Title must be a string.',
            'title.max' => 'Title cannot exceed 255 characters.',

            'release_date.date' => 'Release date must be a valid date.',
            'poster_url.url' => 'Poster URL must be a valid URL.',

            'director.string' => 'Director must be a string.',
            'director.max' => 'Director cannot exceed 255 characters.',

            'runtime_minutes.integer' => 'Runtime must be an integer.',
            'runtime_minutes.min' => 'Runtime cannot be negative.',

            'actors.string' => 'Actors must be a string.',

            'imdb_id.string' => 'IMDb ID must be a string.',
            'imdb_id.unique' => 'This IMDb ID already exists.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], HttpStatusCodeEnum::UNPROCESSABLE_ENTITY->value)
        );
    }
}
