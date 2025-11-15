# Movie Library - Laravel + Vue

A small movie library application built with Laravel and Vue.js, featuring OMDb API integration.

## Features

- **Admin Dashboard** - Manage movies with full CRUD operations
- **OMDb Integration** - Search and import movies from OMDb API
- **Public Catalog** - Vue-based frontend with 4-column grid layout and pagination
- **Movie Details** - View detailed information about each movie
- **Responsive Design** - Works on desktop, tablet, and mobile devices

## Requirements

- PHP 8.2+
- Node.js 18+
- MySQL 8.0+
- Composer
- npm or yarn

## Installation

### 1. Clone the project

```bash
cd movie-library
```

### 2. Install dependencies

```bash
composer install
npm install
```

### 3. Setup environment

```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure database

Edit `.env` and set your database credentials:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=movie_library
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Configure OMDb API

Get an API key from [OMDb API](https://www.omdbapi.com/apikey.aspx) and add it to `.env`:

```
OMDB_API_KEY=your_api_key_here
```

### 6. Run migrations

```bash
php artisan migrate
```

### 7. Start the development servers

Terminal 1 - Laravel API:
```bash
php artisan serve
```

Terminal 2 - Frontend (from `public-catalog` directory):
```bash
cd ../public-catalog
npm run dev
```

## Project Structure

### Backend (Laravel)

- `app/Models/Movie.php` - Movie model with UUID support
- `app/Services/MovieService.php` - Business logic for movies
- `app/Http/Controllers/MovieController.php` - API endpoints
- `app/Http/Requests/` - Request validation classes
- `app/Http/Resources/` - API response formatting
- `routes/api.php` - API routes

### Frontend (Vue)

- `src/views/HomePage.vue` - Public movie catalog grid
- `src/views/MovieDetails.vue` - Movie details page
- `src/views/AdminDashboard.vue` - Admin navigation layout
- `src/views/MoviesList.vue` - Admin movies list with pagination
- `src/views/MovieForm.vue` - Create/edit movie form
- `src/components/ImportOmdb.vue` - OMDb import search
- `src/components/Pagination.vue` - Pagination component

## API Endpoints

### Movies

- `GET /api/movies` - List movies (paginated)
- `GET /api/movies/{uuid}` - Get movie details
- `POST /api/movies` - Create movie
- `PUT /api/movies/{uuid}` - Update movie
- `DELETE /api/movies/{uuid}` - Delete movie
- `POST /api/movies/import` - Import movie from OMDb

## Usage

### Creating Movies

1. Go to Admin Dashboard (`/admin/movies`)
2. Click "Create Movie"
3. Either:
   - Manually enter movie details, OR
   - Search OMDb (title or IMDb ID) and use the results to pre-fill fields
4. Save the movie

### Editing Movies

1. Go to Admin Dashboard
2. Click "Edit" next to the movie you want to update
3. Make changes and save

### Viewing Movies

1. Browse the public catalog at homepage
2. Click on a movie poster to see details
3. Use pagination to navigate between pages

## Database Schema

The `movies` table includes:

- `id` - Primary key
- `uuid` - Unique identifier
- `title` - Movie title
- `release_date` - Release date
- `poster_url` - URL to poster image
- `director` - Director name
- `runtime_minutes` - Runtime in minutes
- `actors` - Comma-separated actors
- `imdb_id` - IMDb identifier
- `timestamps` - created_at, updated_at

## Notes

- Grid layout is responsive: 4 columns on desktop, 3 on tablet, 2 on mobile, 1 on small screens
- Each page shows 10 movies
- Images are displayed at 3:4 aspect ratio
- All fields except title are optional
- IMDb IDs are unique to prevent duplicates from the same source

## License

MIT

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
