# Quick Start Guide

## Prerequisites
- PHP 8.2+
- Node.js 18+
- MySQL 8.0+
- Composer
- npm

## Setup (First Time)

### 1. Backend Setup
```bash
cd api

# Copy environment
cp .env.example .env

# Generate key
php artisan key:generate

# Install dependencies
composer install

# Create database and run migrations
php artisan migrate

# (Optional) Seed with sample data
php artisan db:seed
```

**Update .env with:**
- Database credentials
- OMDb API key (from https://www.omdbapi.com/apikey.aspx)

### 2. Frontend Setup
```bash
cd ../app
npm install
```

## Running the Application

### Terminal 1 - Backend
```bash
cd api
php artisan serve
```
Backend runs at: `http://localhost:8000`

### Terminal 2 - Frontend
```bash
cd app
npm run dev
```
Frontend runs at: `http://localhost:5173` (or shown in terminal)

## Accessing the Application

- **Public Catalog**: http://localhost:5173
- **Admin Dashboard**: http://localhost:5173/admin/movies
- **API Docs**: http://localhost:8000/api/documentation

## First Steps

1. Go to Admin Dashboard: `/admin/movies/create`
2. Search for a movie in OMDb (e.g., "Inception")
3. Click "Use This Data"
4. Save the movie
5. Go back to home page to see it in the catalog

## Common Tasks

### Import a Movie
1. Admin → Create Movie
2. Scroll down to "Import from OMDb"
3. Search by title or IMDb ID (e.g., `tt1375666`)
4. Click "Search OMDb"
5. Click "Use This Data"
6. Save

### Create Movie Manually
1. Admin → Create Movie
2. Fill in the form (only title is required)
3. Save

### Edit a Movie
1. Admin → Movies List
2. Click "Edit" on the movie
3. Make changes
4. Save

### Delete a Movie
1. Admin → Movies List
2. Click "Delete" on the movie
3. Confirm

## Troubleshooting

### API not responding
- Check Laravel is running: `php artisan serve`
- Check port 8000 is available
- Verify `.env` database connection

### OMDb search not working
- Verify OMDB_API_KEY in `.env` is set correctly
- Test API key at https://www.omdbapi.com/

### Frontend not loading
- Check Node dev server: `npm run dev` in public-catalog
- Check port 5173 is available
- Clear browser cache

### Database errors
- Verify MySQL is running
- Run migrations: `php artisan migrate`
- Check database name in .env matches

## File Locations

**Backend Code**
- Controllers: `app/Http/Controllers/`
- Models: `app/Models/`
- Routes: `routes/api.php`
- Migrations: `database/migrations/`

**Frontend Code**
- Views: `src/views/`
- Components: `src/components/`
- Router: `src/main.js`

## More Info

- Laravel docs: https://laravel.com/docs
- Vue docs: https://vuejs.org/guide/
