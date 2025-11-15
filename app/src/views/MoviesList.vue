<template>
  <div class="movies-list">
    <div class="list-header">
      <h2>Movies List</h2>
      <router-link to="/admin/movies/create" class="btn btn-success">+ Create Movie</router-link>
    </div>

    <div class="search-bar">
      <input
        v-model="searchQuery"
        type="text"
        placeholder="Search by title or director..."
        class="search-input"
      />
    </div>

    <div class="controls-bar">
      <div class="sort-controls">
        <label for="sort-by">Sort by:</label>
        <select v-model="sortBy" id="sort-by" class="sort-select">
          <option value="title">Title</option>
          <option value="release_date">Release Date</option>
          <option value="director">Director</option>
        </select>

        <label for="sort-direction">Order:</label>
        <select v-model="sortDirection" id="sort-direction" class="sort-select">
          <option value="asc">Ascending ↑</option>
          <option value="desc">Descending ↓</option>
        </select>
      </div>
    </div>

    <div v-if="loading" class="loading">Loading...</div>
    <div v-else>
      <table v-if="movies.length">
        <thead>
          <tr>
            <th>Title</th>
            <th>Director</th>
            <th>Release Date</th>
            <th>Runtime</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="movie in movies" :key="movie.uuid">
            <td>{{ movie.title }}</td>
            <td>{{ movie.director || '-' }}</td>
            <td>{{ movie.release_date || '-' }}</td>
            <td>{{ movie.runtime_minutes ? `${movie.runtime_minutes} min` : '-' }}</td>
            <td class="actions">
              <router-link :to="`/admin/movies/${movie.uuid}/edit`" class="btn btn-primary">Edit</router-link>
              <button @click="deleteMovie(movie.uuid)" class="btn btn-danger">Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
      <p v-else class="no-data">No movies found. <router-link to="/admin/movies/create">Create one</router-link></p>

      <div v-if="lastPage > 1" class="pagination">
        <button 
          v-for="page in lastPage" 
          :key="page"
          @click="currentPage = page"
          :class="{ active: currentPage === page }"
          class="page-btn"
        >
          {{ page }}
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue'
import axios from 'axios'

const movies = ref([])
const currentPage = ref(1)
const lastPage = ref(1)
const loading = ref(false)
const searchQuery = ref('')
const sortBy = ref('title')
const sortDirection = ref('asc')
let debounceTimer = null

const API_URL = 'http://localhost:8000/api/movies'

const getErrorMessage = (error) => {
  const response = error.response?.data
  
  if (response?.errors && typeof response.errors === 'object') {
    for (const field in response.errors) {
      const fieldErrors = response.errors[field]
      if (Array.isArray(fieldErrors) && fieldErrors.length > 0) {
        return fieldErrors[0]
      }
    }
  }
  
  if (response?.message) {
    return response.message
  }
  
  return 'Operation failed'
}

const fetchMovies = async (page = 1, search = '', sort = 'title', direction = 'asc') => {
  loading.value = true
  try {
    const params = new URLSearchParams()
    params.append('page', page)
    if (search) {
      params.append('search_key', search)
    }
    params.append('sort_by', sort)
    params.append('sort_direction', direction)
    
    const res = await axios.get(`${API_URL}?${params}`)
    movies.value = res.data.data
    lastPage.value = res.data.last_page
  } catch (err) {
    console.error('Error fetching movies:', err)
    alert(getErrorMessage(err))
  } finally {
    loading.value = false
  }
}

const handleSearch = () => {
  clearTimeout(debounceTimer)
  debounceTimer = setTimeout(() => {
    currentPage.value = 1
    fetchMovies(1, searchQuery.value, sortBy.value, sortDirection.value)
  }, 500)
}

const deleteMovie = async (uuid) => {
  if (!confirm('Are you sure you want to delete this movie?')) return

  try {
    const response = await axios.delete(`${API_URL}/${uuid}`)
    alert(response.data.message || 'Movie deleted successfully')
    fetchMovies(currentPage.value)
  } catch (err) {
    console.error('Error deleting movie:', err)
    alert(getErrorMessage(err))
  }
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
.movies-list {
  background: white;
  padding: 2rem;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.list-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 2rem;
}

.list-header h2 {
  margin: 0;
}

.btn-success {
  background-color: #27ae60;
  color: white;
  padding: 0.75rem 1.5rem;
  border-radius: 4px;
  text-decoration: none;
  border: none;
  cursor: pointer;
  transition: opacity 0.2s;
}

.btn-success:hover {
  opacity: 0.85;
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

table {
  width: 100%;
  border-collapse: collapse;
}

thead {
  background-color: #ecf0f1;
}

th, td {
  padding: 1rem;
  text-align: left;
  border-bottom: 1px solid #ddd;
}

th {
  font-weight: 600;
  color: #2c3e50;
}

.actions {
  display: flex;
  gap: 0.5rem;
}

.btn {
  padding: 0.5rem 1rem;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  text-decoration: none;
  font-size: 0.875rem;
  transition: opacity 0.2s;
}

.btn-primary {
  background-color: #3498db;
  color: white;
  display: inline-block;
}

.btn-primary:hover {
  opacity: 0.8;
}

.btn-danger {
  background-color: #e74c3c;
  color: white;
}

.btn-danger:hover {
  opacity: 0.8;
}

.no-data {
  text-align: center;
  padding: 2rem;
  color: #7f8c8d;
}

.pagination {
  display: flex;
  gap: 0.5rem;
  margin-top: 2rem;
  justify-content: center;
}

.page-btn {
  padding: 0.5rem 1rem;
  border: 1px solid #bdc3c7;
  background-color: white;
  border-radius: 4px;
  cursor: pointer;
  transition: all 0.2s;
}

.page-btn.active {
  background-color: #3498db;
  color: white;
  border-color: #3498db;
}

.loading {
  text-align: center;
  padding: 2rem;
  color: #7f8c8d;
}
</style>
