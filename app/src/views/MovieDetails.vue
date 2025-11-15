<template>
  <div class="movie-details">
    <router-link to="/" class="back-link">← Back to Catalog</router-link>

    <div v-if="loading" class="loading">Loading...</div>
    <div v-else-if="movie" class="details-container">
      <div class="poster-section">
        <img 
          v-if="movie.poster_url" 
          :src="movie.poster_url" 
          :alt="movie.title"
          class="poster"
        />
        <div v-else class="no-poster">No Poster Available</div>
      </div>

      <div class="info-section">
        <h1>{{ movie.title }}</h1>
        
        <div class="info-grid">
          <div class="info-item">
            <label>Director</label>
            <p>{{ movie.director || 'N/A' }}</p>
          </div>

          <div class="info-item">
            <label>Release Date</label>
            <p>{{ formatDate(movie.release_date) }}</p>
          </div>

          <div class="info-item">
            <label>Runtime</label>
            <p>{{ movie.runtime_minutes ? `${movie.runtime_minutes} minutes` : 'N/A' }}</p>
          </div>

          <div class="info-item">
            <label>IMDb ID</label>
            <p>{{ movie.imdb_id || 'N/A' }}</p>
          </div>
        </div>

        <div class="info-item full-width">
          <label>Actors</label>
          <p>{{ movie.actors || 'N/A' }}</p>
        </div>
      </div>
    </div>

    <div v-else class="error">
      <p>Movie not found</p>
      <router-link to="/">Go back to catalog</router-link>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import axios from 'axios'

const route = useRoute()
const movie = ref(null)
const loading = ref(true)

const formatDate = (date) => {
  if (!date) return 'N/A'
  return new Date(date).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
}

const fetchMovie = async () => {
  try {
    const res = await axios.get(`http://localhost:8000/api/movies/${route.params.uuid}`)
    movie.value = res.data
  } catch (err) {
    console.error('Error fetching movie:', err)
  } finally {
    loading.value = false
  }
}

onMounted(fetchMovie)
</script>

<style scoped>
.movie-details {
  max-width: 1000px;
  margin: 0 auto;
  padding: 2rem;
}

.back-link {
  color: #3498db;
  text-decoration: none;
  margin-bottom: 2rem;
  display: inline-block;
  transition: color 0.2s;
}

.back-link:hover {
  color: #2980b9;
  text-decoration: underline;
}

.loading,
.error {
  text-align: center;
  padding: 2rem;
  font-size: 1.1rem;
  color: #7f8c8d;
}

.error {
  color: #e74c3c;
}

.error a {
  display: inline-block;
  margin-top: 1rem;
  padding: 0.75rem 1.5rem;
  background-color: #3498db;
  color: white;
  text-decoration: none;
  border-radius: 4px;
  transition: opacity 0.2s;
}

.error a:hover {
  opacity: 0.8;
}

.details-container {
  display: grid;
  grid-template-columns: 300px 1fr;
  gap: 3rem;
  background: white;
  padding: 2rem;
  border-radius: 8px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.poster-section {
  display: flex;
  align-items: flex-start;
}

.poster {
  width: 100%;
  border-radius: 4px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.no-poster {
  width: 100%;
  aspect-ratio: 3 / 4;
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: #ecf0f1;
  color: #7f8c8d;
  border-radius: 4px;
}

.info-section h1 {
  margin-top: 0;
  margin-bottom: 2rem;
  font-size: 2rem;
}

.info-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1.5rem;
  margin-bottom: 2rem;
}

.info-item {
  background-color: #f9f9f9;
  padding: 1.5rem;
  border-radius: 4px;
}

.info-item.full-width {
  grid-column: 1 / -1;
}

.info-item label {
  display: block;
  font-weight: 600;
  color: #2c3e50;
  margin-bottom: 0.5rem;
  font-size: 0.9rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.info-item p {
  margin: 0;
  color: #34495e;
  line-height: 1.6;
  word-break: break-word;
}

@media (max-width: 768px) {
  .details-container {
    grid-template-columns: 1fr;
  }

  .info-grid {
    grid-template-columns: 1fr;
  }

  .info-section h1 {
    font-size: 1.5rem;
  }
}
</style>