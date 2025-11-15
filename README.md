# Movie Library

A full-stack movie management system with admin dashboard and public catalog.

## 🚀 Quick Start

**Prerequisites:** Node.js, PHP 8.2+, MySQL

```bash
# 1. Backend setup
cd api
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate
php artisan serve

# 2. Frontend setup (new terminal)
cd app
npm install
npm run dev
```

Then open http://localhost:5173

**Detailed setup:** See [QUICKSTART.md](./QUICKSTART.md)

---

## 📋 Features

### Admin Dashboard (`/admin/movies`)
- ✅ Create, read, update, delete movies
- ✅ Import movies from OMDb API by title or IMDb ID
- ✅ Full form validation with error messages
- ✅ Movie poster preview
- ✅ Search by title or director
- ✅ Sort by title, release date, or director
- ✅ Edit existing movies

### Public Catalog (`/`)
- ✅ Browse all movies in responsive grid
- ✅ Paginated view (12 movies per page)
- ✅ Search by title or director
- ✅ Sort by title, release date, or director
- ✅ View full movie details
- ✅ Mobile-responsive design

---

## 🛠️ Tech Stack

**Backend:** Laravel 11, PHP 8.2+, MySQL  
**Frontend:** Vue 3, Vue Router, Axios  
**External:** OMDb API

---

## 🔌 API Endpoints

| Method | Endpoint | Purpose |
|--------|----------|---------|
| GET | `/api/movies` | List all movies (paginated) |
| POST | `/api/movies` | Create new movie |
| GET | `/api/movies/{uuid}` | Get specific movie |
| PUT | `/api/movies/{uuid}` | Update movie |
| DELETE | `/api/movies/{uuid}` | Delete movie |
| POST | `/api/movies/import` | Search OMDb and import |

---

## 📁 Project Structure

```
api/                        ← Backend
  ├── app/Http/Controllers/MovieController.php
  ├── app/Services/MovieService.php
  ├── routes/api.php
  └── database/migrations

app/                        ← Frontend
  ├── src/views/
  │   ├── HomePage.vue
  │   ├── AdminDashboard.vue
  │   └── MovieForm.vue
  └── package.json
```

---

## ⚙️ Configuration

Set in `.env`:

```env
OMDB_API_URL=https://www.omdbapi.com
OMDB_API_KEY=your_api_key_here
```

Get free API key: https://www.omdbapi.com/apikey.aspx

---

## 📚 Documentation

- **[QUICKSTART.md](./QUICKSTART.md)** - Installation & setup
- **[ARCHITECTURE.md](./ARCHITECTURE.md)** - System design & data flow

---

## ✅ Status

All core requirements implemented:
- ✅ Admin CRUD operations
- ✅ Public catalog with pagination
- ✅ OMDb API integration
- ✅ Form validation
- ✅ Error handling
- ✅ Responsive UI
