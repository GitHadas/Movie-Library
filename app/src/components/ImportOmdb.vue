<template>
  <div class="omdb-import">
    <div class="search-container">
      <input 
        v-model="searchQuery"
        type="text"
        placeholder="Search by title or IMDb ID (e.g., tt1375666)"
        @keyup.enter="searchOmdb"
      />
      <button @click="searchOmdb" :disabled="!searchQuery || isSearching" class="btn">
        {{ isSearching ? 'Searching...' : 'Search OMDb' }}
      </button>
    </div>

    <div v-if="error" class="error">{{ error }}</div>

    <div v-if="searchResult" class="result">
      <div class="result-header">
        <h4>Found: {{ searchResult.title }}</h4>
        <button @click="searchResult = null" class="btn-close">✕</button>
      </div>

      <div class="result-content">
        <div class="result-poster">
          <img 
            v-if="searchResult.poster_url" 
            :src="searchResult.poster_url" 
            :alt="searchResult.title"
            @error="posterLoadError = true"
          />
          <div v-else-if="posterLoadError" class="no-image">Failed to load</div>
          <div v-else class="no-image">No poster</div>
        </div>

        <div class="result-details">
          <p><strong>Title:</strong> {{ searchResult.title }}</p>
          <p><strong>Director:</strong> {{ searchResult.director || 'N/A' }}</p>
          <p><strong>Actors:</strong> {{ searchResult.actors || 'N/A' }}</p>
          <p><strong>Release Date:</strong> {{ searchResult.release_date || 'N/A' }}</p>
          <p><strong>Runtime:</strong> {{ searchResult.runtime_minutes ? `${searchResult.runtime_minutes} min` : 'N/A' }}</p>
          <p><strong>IMDb ID:</strong> {{ searchResult.imdb_id || 'N/A' }}</p>
        </div>
      </div>

      <button @click="selectMovie" class="btn btn-select">Use This Data</button>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import axios from 'axios'

const emit = defineEmits(['movie-selected'])

const searchQuery = ref('')
const isSearching = ref(false)
const searchResult = ref(null)
const error = ref('')
const posterLoadError = ref(false)

const API_URL = 'http://localhost:8000/api/movies/import'

const searchOmdb = async () => {
  if (!searchQuery.value.trim()) return

  isSearching.value = true
  error.value = ''
  searchResult.value = null
  posterLoadError.value = false

  try {
    const res = await axios.post(API_URL, { query: searchQuery.value })
    searchResult.value = res.data
  } catch (err) {
    if (err.response?.status === 404) {
      error.value = 'Movie not found in OMDb. Try a different search term.'
    } else if (err.response?.status === 400) {
      error.value = 'OMDb API key is not configured. Please check server configuration.'
    } else {
      error.value = err.response?.data?.message || 'Error searching OMDb'
    }
  } finally {
    isSearching.value = false
  }
}

const selectMovie = () => {
  emit('movie-selected', searchResult.value)
  searchQuery.value = ''
  searchResult.value = null
  error.value = ''
}
</script>

<style scoped>
.omdb-import {
  padding: 1.5rem;
  background-color: #ecf0f1;
  border-radius: 8px;
}

.search-container {
  display: flex;
  gap: 0.5rem;
  margin-bottom: 1rem;
}

.search-container input {
  flex: 1;
  padding: 0.75rem;
  border: 1px solid #bdc3c7;
  border-radius: 4px;
  font-size: 1rem;
}

.search-container input:focus {
  outline: none;
  border-color: #3498db;
  box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
}

.btn {
  padding: 0.75rem 1.5rem;
  background-color: #3498db;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-size: 1rem;
  transition: opacity 0.2s;
}

.btn:hover:not(:disabled) {
  opacity: 0.8;
}

.btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.error {
  background-color: #fadbd8;
  color: #c0392b;
  padding: 1rem;
  border-radius: 4px;
  margin-bottom: 1rem;
}

.result {
  background-color: white;
  padding: 1.5rem;
  border-radius: 4px;
  margin-top: 1rem;
}

.result-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1rem;
}

.result-header h4 {
  margin: 0;
  color: #2c3e50;
}

.btn-close {
  background: none;
  border: none;
  font-size: 1.5rem;
  cursor: pointer;
  color: #7f8c8d;
  padding: 0;
}

.btn-close:hover {
  color: #2c3e50;
}

.result-content {
  display: grid;
  grid-template-columns: 150px 1fr;
  gap: 1.5rem;
  margin-bottom: 1.5rem;
}

.result-poster {
  border: 1px solid #ecf0f1;
  border-radius: 4px;
  aspect-ratio: 3 / 4;
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: #f9f9f9;
  overflow: hidden;
}

.result-poster img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.no-image {
  color: #7f8c8d;
  text-align: center;
  font-size: 0.9rem;
}

.result-details p {
  margin: 0.5rem 0;
  font-size: 0.95rem;
  line-height: 1.4;
}

.btn-select {
  background-color: #27ae60;
  width: 100%;
}

.btn-select:hover {
  opacity: 0.8;
}

@media (max-width: 600px) {
  .search-container {
    flex-direction: column;
  }

  .result-content {
    grid-template-columns: 1fr;
  }
}
</style>
