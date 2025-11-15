# Movie Library Frontend

Vue 3 frontend for the Movie Library application.

## Features

- **Public Catalog** - 4-column responsive grid layout with movie posters
- **Movie Details** - Detailed view with all movie information
- **Admin Dashboard** - Full CRUD interface for managing movies
- **OMDb Integration** - Search and import movies from OMDb API
- **Pagination** - Navigate through movies with next/prev controls

## Tech Stack

- Vue 3 with `<script setup>`
- Vue Router for navigation
- Axios for API requests
- Vite for bundling

## Setup

### Install dependencies

```bash
npm install
```

### Development server

```bash
npm run dev
```

Frontend will be available at `http://localhost:5173` (or another port if 5173 is in use).

### Production build

```bash
npm run build
```

Preview the build:
```bash
npm run preview
```

## Project Structure

```
src/
├── views/
│   ├── HomePage.vue           # Public catalog grid (4x3)
│   ├── MovieDetails.vue       # Movie details page
│   ├── AdminDashboard.vue     # Admin layout
│   ├── MoviesList.vue         # Admin movies list
│   └── MovieForm.vue          # Create/edit form
├── components/
│   ├── ImportOmdb.vue         # OMDb search component
│   ├── Pagination.vue         # Pagination component
│   └── HelloWorld.vue         # Example component
├── App.vue                    # Root component
├── main.js                    # Router setup & app initialization
└── style.css                  # Global styles
```

## Key Routes

- `/` - Public home page with movie catalog
- `/movie/:uuid` - Movie details page
- `/admin/movies` - Admin movies list
- `/admin/movies/create` - Create new movie
- `/admin/movies/:uuid/edit` - Edit movie

## API Integration

The frontend communicates with the Laravel API at `http://localhost:8000/api`.

### Key endpoints used:

- `GET /movies` - Fetch paginated movie list
- `GET /movies/:uuid` - Fetch single movie
- `POST /movies` - Create movie
- `PUT /movies/:uuid` - Update movie
- `DELETE /movies/:uuid` - Delete movie
- `POST /movies/import` - Import from OMDb

## Styling

Global styles are in `style.css`. Each component has scoped styles for isolation.

The grid layout is responsive:
- Desktop (1200px+): 4 columns
- Tablet (769-1200px): 3 columns
- Mobile (481-768px): 2 columns
- Small (≤480px): 1 column

## Notes

- All API requests include error handling
- Missing poster images show a placeholder
- Date formatting is localized to en-US
- The app uses UUID for movie identification
