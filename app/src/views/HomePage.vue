<template>
  <div class="home-page">
    <header class="page-header">
      <h1>Movie Catalog</h1>
      <router-link to="/admin/movies" class="admin-link">Admin Dashboard →</router-link>
    </header>

    <div class="search-bar">
      <input
        v-model="searchQuery"
        type="text"
        placeholder="Search movies by title or director..."
        class="search-input"
      />
    </div>

    <div class="controls-bar">
      <div class="sort-controls">
        <label for="sort-by">Sort by:</label>
        <select v-model="sortBy" id="sort-by" class="sort-select">
          <option value="title">title</option>
          <option value="release_date">release date</option>
          <option value="director">director</option>
        </select>

        <label for="sort-direction">Order:</label>
        <select v-model="sortDirection" id="sort-direction" class="sort-select">
          <option value="asc">ascending ↑</option>
          <option value="desc">descending ↓</option>
        </select>
      </div>
    </div>

    <div class="pagination-top">
      <button 
        v-if="currentPage > 1"
        @click="currentPage--"
        class="btn btn-nav"
      >
        ← Previous
      </button>
      <span class="page-info">Page {{ currentPage }} of {{ lastPage }}</span>
      <button 
        v-if="currentPage < lastPage"
        @click="currentPage++"
        class="btn btn-nav"
      >
        Next →
      </button>
    </div>

    <div class="grid">
      <div v-for="movie in movies" :key="movie.uuid" class="movie-card">
        <router-link :to="`/movie/${movie.uuid}`">
          <img 
            v-if="movie.poster_url" 
            :src="movie.poster_url" 
            :alt="movie.title"
            class="poster"
          />
          <div v-else class="no-poster">No Poster</div>
          <h3>{{ movie.title }}</h3>
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import axios from 'axios'
import Pagination from '../components/Pagination.vue'

const movies = ref([])
const currentPage = ref(1)
const lastPage = ref(1)
const searchQuery = ref('')
const sortBy = ref('title')
const sortDirection = ref('asc')
let debounceTimer = null

const fetchMovies = async (page = 1, search = '', sort = 'title', direction = 'asc') => {
  try {
    const params = new URLSearchParams()
    params.append('page', page)
    if (search) {
      params.append('search_key', search)
    }
    params.append('sort_by', sort)
    params.append('sort_direction', direction)
    
    const res = await axios.get(`http://localhost:8000/api/movies?${params}`)
    movies.value = res.data.data
    lastPage.value = res.data.last_page
  } catch (err) {
    console.error('Error fetching movies:', err)
  }
}

const handleSearch = () => {
  clearTimeout(debounceTimer)
  debounceTimer = setTimeout(() => {
    currentPage.value = 1
    fetchMovies(1, searchQuery.value, sortBy.value, sortDirection.value)
  }, 500)
}

watch(currentPage, (newPage) => {
  fetchMovies(newPage, searchQuery.value, sortBy.value, sortDirection.value)
})

watch(searchQuery, () => {
  handleSearch()
})

watch([sortBy, sortDirection], () => {
  currentPage.value = 1
  fetchMovies(1, searchQuery.value, sortBy.value, sortDirection.value)
})

onMounted(() => fetchMovies(currentPage.value, '', sortBy.value, sortDirection.value))
</script>

<style scoped>
.home-page {
  max-width: 1400px;
  margin: 0 auto;
  padding: 2rem;
}

.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 2rem;
}

.page-header h1 {
  margin: 0;
}

.admin-link {
  background-color: #3498db;
  color: white;
  padding: 0.75rem 1.5rem;
  border-radius: 4px;
  text-decoration: none;
  transition: opacity 0.2s;
}

.admin-link:hover {
  opacity: 0.8;
}

.search-bar {
  margin-bottom: 1.5rem;
}

.search-input {
  width: 100%;
  padding: 0.75rem 1rem;
  font-size: 1rem;
  border: 2px solid #ecf0f1;
  border-radius: 4px;
  transition: border-color 0.2s;
}

.search-input:focus {
  outline: none;
  border-color: #3498db;
}

.search-input::placeholder {
  color: #95a5a6;
}

.controls-bar {
  display: flex;
  gap: 1.5rem;
  margin-bottom: 2rem;
  align-items: flex-end;
}

.sort-controls {
  display: flex;
  gap: 1rem;
  align-items: flex-end;
}

.sort-controls label {
  font-weight: 600;
  color: #2c3e50;
  margin: 0;
}

.sort-select {
  padding: 0.5rem 0.75rem;
  border: 2px solid #ecf0f1;
  border-radius: 4px;
  background-color: white;
  font-size: 0.95rem;
  cursor: pointer;
  transition: border-color 0.2s;
}

.sort-select:focus {
  outline: none;
  border-color: #3498db;
}

.pagination-top {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 1rem;
  margin-bottom: 2rem;
  flex-wrap: wrap;
}

.btn-nav {
  background-color: #3498db;
  color: white;
  padding: 0.6rem 1.2rem;
  border: none;
  border-radius: 4px;
  font-size: 0.95rem;
  cursor: pointer;
  transition: background-color 0.2s;
}

.btn-nav:hover {
  background-color: #2980b9;
}

.btn-nav:disabled {
  background-color: #bdc3c7;
  cursor: not-allowed;
}

.page-info {
  font-size: 0.95rem;
  color: #2c3e50;
  font-weight: 600;
}

.grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 1.5rem;
  margin-bottom: 2rem;
}

.movie-card {
  background: white;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  transition: transform 0.2s, box-shadow 0.2s;
}

.movie-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.movie-card a {
  text-decoration: none;
  color: inherit;
  display: block;
}

.movie-card .poster {
  width: 100%;
  aspect-ratio: 3 / 4;
  object-fit: cover;
}

.movie-card .no-poster {
  width: 100%;
  aspect-ratio: 3 / 4;
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: #ecf0f1;
  color: #7f8c8d;
}

.movie-card h3 {
  margin: 0.75rem;
  font-size: 0.9rem;
  line-height: 1.3;
  display: -webkit-box;
  -webkit-line-clamp: 1;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

@media (max-width: 1200px) {
  .grid {
    grid-template-columns: repeat(3, 1fr);
  }
}

@media (max-width: 768px) {
  .grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
  }
}

@media (max-width: 480px) {
  .grid {
    grid-template-columns: 1fr;
  }
}
</style>