# Application Architecture & File Structure

## System Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                    MOVIE LIBRARY APP                         │
└─────────────────────────────────────────────────────────────┘

┌──────────────────────────┐           ┌──────────────────────────┐
│   VUE FRONTEND           │           │   LARAVEL BACKEND        │
│   (Port 5173)            │           │   (Port 8000)            │
├──────────────────────────┤           ├──────────────────────────┤
│                          │           │                          │
│  Home Page (/)           │           │  API Endpoints:          │
│  ├─ Grid (4×3)           │──HTTP──→  │  ├─ GET /movies          │
│  └─ Pagination           │           │  ├─ POST /movies         │
│                          │           │  ├─ PUT /movies/:uuid    │
│  Movie Details           │           │  ├─ DELETE /movies/:uuid │
│  └─ Full Info            │           │  ├─ POST /movies/import  │
│                          │           │  └─ GET /movies/:uuid    │
│  Admin Dashboard         │           │                          │
│  ├─ Movies List          │           │  Services:               │
│  ├─ Create Movie         │           │  ├─ MovieService        │
│  ├─ Edit Movie           │           │  └─ MovieController     │
│  └─ Delete Movie         │           │                          │
│                          │           │  Database:               │
│  OMDb Import             │           │  └─ Movies Table         │
│  └─ Search & Preview     │           │     (UUID, fields...)    │
│                          │           │                          │
└──────────────────────────┘           └──────────────────────────┘

                              ↓
                         ┌────────────┐
                         │  OMDb API  │
                         │ (External) │
                         └────────────┘
```

---

## Directory Overview

**Backend:** `api/` - Laravel API with validation & business logic  
**Frontend:** `app/` - Vue 3 admin dashboard & public catalog  

Full file structure details available in respective README.md files.

---

## Application Flow

### User Journey 1: Browse Movies (Public)

```
1. Visit http://localhost:5173/
   ↓
2. HomePage loads
   ├─ Fetches GET /api/movies?page=1
   ├─ Renders 4-column grid
   └─ Shows pagination
   ↓
3. User clicks movie
   ↓
4. Navigate to /movie/:uuid
   ├─ Fetches GET /api/movies/:uuid
   └─ Displays full movie details
   ↓
5. User clicks back
   ↓
6. Return to HomePage
```

### User Journey 2: Create Movie from OMDb (Admin)

```
1. Visit http://localhost:5173/admin/movies/create
   ↓
2. MovieForm loads with empty form
   ↓
3. Scroll to "Import from OMDb"
   ↓
4. Type "Inception" and click search
   ├─ POST /api/movies/import
   ├─ Laravel calls OMDb API
   ├─ Returns movie data
   └─ ImportOmdb shows preview
   ↓
5. User clicks "Use This Data"
   ├─ Form fields auto-populate
   └─ Poster preview shows
   ↓
6. User clicks "Create Movie"
   ├─ POST /api/movies
   ├─ Laravel validates
   ├─ Database stores movie
   └─ Redirects to /admin/movies
```

### User Journey 3: Edit Movie (Admin)

```
1. Visit http://localhost:5173/admin/movies
   ├─ Fetches GET /api/movies?page=1
   └─ Shows movies in table
   ↓
2. Click "Edit" on a movie
   ↓
3. Navigate to /admin/movies/:uuid/edit
   ├─ Fetches GET /api/movies/:uuid
   ├─ Loads form with data
   └─ Shows poster preview
   ↓
4. User modifies fields
   ↓
5. Click "Update Movie"
   ├─ PUT /api/movies/:uuid
   ├─ Laravel validates
   ├─ Database updates
   └─ Redirects to list
```

---

## Component Hierarchy

```
App.vue
├── AdminDashboard.vue (layout)
│   ├── MoviesList.vue (view)
│   │   └─ Shows: Edit, Delete buttons
│   └── MovieForm.vue (view)
│       └─ ImportOmdb.vue (component)
├── HomePage.vue (view)
│   ├─ Pagination.vue (component)
│   └─ Movie cards
└── MovieDetails.vue (view)
    └─ Back link to HomePage
```

---

## API Request Flow

```
┌─────────────┐
│   Vue App   │
└──────┬──────┘
       │ HTTP GET/POST/PUT/DELETE
       ↓
┌─────────────────────────┐
│  MovieController        │
│  - index()              │
│  - store()              │
│  - show()               │
│  - update()             │
│  - destroy()            │
│  - import()             │
└──────┬──────────────────┘
       │
       ↓
┌─────────────────────────┐
│  MovieService           │
│  - Business Logic       │
│  - Validation           │
│  - OMDb API calls       │
└──────┬──────────────────┘
       │
       ↓
┌─────────────────────────┐
│  Movie Model            │
│  - Database Queries     │
│  - Relationships        │
└──────┬──────────────────┘
       │
       ↓
┌─────────────────────────┐
│  MySQL Database         │
│  - Movies Table         │
└─────────────────────────┘
```

---

## Data Model

### Movie Table Structure

```
┌─────────────────────────────────────┐
│            MOVIES                   │
├─────────────────────────────────────┤
│ id                    [Primary Key]  │
│ uuid                  [Unique UUID]  │
│ title                 [String]       │
│ release_date          [Date]         │
│ poster_url            [URL]          │
│ director              [String]       │
│ runtime_minutes       [Integer]      │
│ actors                [Text]         │
│ imdb_id               [String]       │
│ created_at            [Timestamp]    │
│ updated_at            [Timestamp]    │
└─────────────────────────────────────┘
```

---

## API Endpoints Summary

```
╔════════════════════════════════════════════════════════════╗
║                    API ENDPOINTS                           ║
╠════════════════════════════════════════════════════════════╣
║ GET    /api/movies                 → List (paginated)      ║
║ POST   /api/movies                 → Create                ║
║ GET    /api/movies/:uuid           → Get one               ║
║ PUT    /api/movies/:uuid           → Update                ║
║ DELETE /api/movies/:uuid           → Delete                ║
║ POST   /api/movies/import          → OMDb search           ║
╚════════════════════════════════════════════════════════════╝
```

---

## Technology Stack

### Frontend
- **Vue 3** - UI framework
- **Vue Router** - Navigation
- **Axios** - HTTP client
- **Vite** - Build tool
- **CSS3** - Styling

### Backend
- **Laravel 11** - Framework
- **PHP 8.2+** - Language
- **MySQL** - Database
- **Composer** - Package manager

### External APIs
- **OMDb API** - Movie data source

---

## Configuration Flow

```
┌──────────────┐
│  .env file   │
├──────────────┤
│ DB_HOST      │
│ DB_DATABASE  │
│ OMDB_API_KEY │
│ APP_KEY      │
└──────┬───────┘
       │
       ↓
┌──────────────────────┐
│ config/ files        │
├──────────────────────┤
│ database.php         │
│ cors.php             │
│ services.php         │
└──────┬───────────────┘
       │
       ↓
┌──────────────────────┐
│ Laravel App          │
│ Vue App              │
└──────────────────────┘
```

---

## Deployment Architecture

For production:

```
┌─────────────────────────────────────┐
│         CDN / Static Files          │
│  (Frontend build: npm run build)    │
└────────────┬────────────────────────┘
             │
             ↓
┌─────────────────────────────────────┐
│  Reverse Proxy (Nginx)              │
└────────────┬────────────────────────┘
             │
    ┌────────┴────────┐
    ↓                 ↓
┌────────────┐  ┌────────────┐
│ Frontend   │  │ Backend    │
│ (Vite)     │  │ (Laravel)  │
└────────────┘  └─────┬──────┘
                      │
                      ↓
              ┌──────────────────┐
              │ MySQL Database   │
              │ (with backups)   │
              └──────────────────┘
```

---

**For setup instructions, see [QUICKSTART.md](./QUICKSTART.md)**
