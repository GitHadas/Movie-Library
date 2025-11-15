<template>
  <div class="movie-form">
    <h2>{{ isEditing ? 'Edit Movie' : 'Create Movie' }}</h2>
    
    <div class="form-container">
      <div class="form-section">
        <h3>Movie Details</h3>
        <form @submit.prevent="submitForm">
          <div class="form-group">
            <label for="title">Title *</label>
            <input 
              v-model="form.title" 
              type="text" 
              id="title"
              required
              placeholder="Enter movie title"
            />
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="release_date">Release Date</label>
              <input 
                v-model="form.release_date" 
                type="date" 
                id="release_date"
              />
            </div>
            <div class="form-group">
              <label for="runtime">Runtime (minutes)</label>
              <input 
                v-model.number="form.runtime_minutes" 
                type="number" 
                id="runtime"
                min="0"
              />
            </div>
          </div>

          <div class="form-group">
            <label for="director">Director</label>
            <input 
              v-model="form.director" 
              type="text" 
              id="director"
              placeholder="e.g., Christopher Nolan"
            />
          </div>

          <div class="form-group">
            <label for="actors">Actors</label>
            <textarea 
              v-model="form.actors" 
              id="actors"
              placeholder="e.g., Leonardo DiCaprio, Tom Hardy"
              rows="3"
            ></textarea>
          </div>

          <div class="form-group">
            <label for="poster_url">Poster URL</label>
            <input 
              v-model="form.poster_url" 
              type="url" 
              id="poster_url"
              placeholder="https://..."
            />
          </div>

          <div class="form-group">
            <label for="imdb_id">IMDb ID</label>
            <input 
              v-model="form.imdb_id" 
              type="text" 
              id="imdb_id"
              placeholder="e.g., tt1375666"
            />
          </div>

          <button type="submit" class="btn btn-submit" :disabled="isSubmitting">
            {{ isSubmitting ? 'Saving...' : (isEditing ? 'Update Movie' : 'Create Movie') }}
          </button>
          <router-link to="/admin/movies" class="btn btn-cancel">Cancel</router-link>
        </form>
      </div>

      <div class="preview-section">
        <h3>Poster Preview</h3>
        <div class="poster-preview">
          <img 
            v-if="form.poster_url" 
            :src="form.poster_url" 
            :alt="form.title"
            @error="posterError = true"
          />
          <div v-else-if="posterError" class="error-message">
            Failed to load poster
          </div>
          <div v-else class="no-poster">No poster URL provided</div>
        </div>
      </div>
    </div>

    <div v-if="!isEditing" class="omdb-section">
      <hr />
      <h3>Or Import from OMDb</h3>
      <ImportOmdb @movie-selected="fillFormFromOmdb" />
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import axios from 'axios'
import ImportOmdb from '../components/ImportOmdb.vue'

const route = useRoute()
const router = useRouter()

const isEditing = ref(false)
const isSubmitting = ref(false)
const posterError = ref(false)

const form = ref({
  title: '',
  release_date: '',
  poster_url: '',
  director: '',
  runtime_minutes: null,
  actors: '',
  imdb_id: '',
})

const API_URL = 'http://localhost:8000/api/movies'

const getFirstErrorMessage = (error) => {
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
  
  return 'Failed to save movie'
}

const fillFormFromOmdb = (movieData) => {
  form.value = {
    ...form.value,
    ...movieData,
  }
  posterError.value = false
}

const submitForm = async () => {
  isSubmitting.value = true
  try {
    const data = {
      title: form.value.title,
      release_date: form.value.release_date || null,
      poster_url: form.value.poster_url || null,
      director: form.value.director || null,
      runtime_minutes: form.value.runtime_minutes || null,
      actors: form.value.actors || null,
      imdb_id: form.value.imdb_id || null,
    }

    let response
    if (isEditing.value) {
      response = await axios.put(`${API_URL}/${route.params.uuid}`, data)
    } else {
      response = await axios.post(API_URL, data)
    }

    alert(response.data.message || 'Operation successful')
    router.push('/admin/movies')
  } catch (err) {
    console.error('Error saving movie:', err)
    alert(getFirstErrorMessage(err))
  } finally {
    isSubmitting.value = false
  }
}

const loadMovie = async () => {
  try {
    const res = await axios.get(`${API_URL}/${route.params.uuid}`)
    const movie = res.data
    form.value = {
      title: movie.title,
      release_date: movie.release_date,
      poster_url: movie.poster_url,
      director: movie.director,
      runtime_minutes: movie.runtime_minutes,
      actors: movie.actors,
      imdb_id: movie.imdb_id,
    }
  } catch (err) {
    console.error('Error loading movie:', err)
    alert('Failed to load movie')
    router.push('/admin/movies')
  }
}

onMounted(() => {
  if (route.params.uuid) {
    isEditing.value = true
    loadMovie()
  }
})
</script>

<style scoped>
.movie-form {
  background: white;
  padding: 2rem;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.movie-form h2 {
  margin-top: 0;
  margin-bottom: 2rem;
}

.form-container {
  display: grid;
  grid-template-columns: 1fr 300px;
  gap: 2rem;
  margin-bottom: 2rem;
}

.form-section h3,
.preview-section h3 {
  margin-top: 0;
  margin-bottom: 1.5rem;
  font-size: 1.1rem;
  color: #2c3e50;
}

.form-group {
  margin-bottom: 1.5rem;
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
}

label {
  display: block;
  margin-bottom: 0.5rem;
  font-weight: 600;
  color: #2c3e50;
}

input[type="text"],
input[type="email"],
input[type="url"],
input[type="date"],
input[type="number"],
textarea {
  width: 100%;
  padding: 0.75rem;
  border: 1px solid #bdc3c7;
  border-radius: 4px;
  font-family: inherit;
  font-size: 1rem;
}

input:focus,
textarea:focus {
  outline: none;
  border-color: #3498db;
  box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
}

textarea {
  resize: vertical;
}

.poster-preview {
  border: 2px solid #ecf0f1;
  border-radius: 4px;
  aspect-ratio: 3 / 4;
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: #f9f9f9;
  overflow: hidden;
}

.poster-preview img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.no-poster,
.error-message {
  color: #7f8c8d;
  text-align: center;
  font-size: 0.9rem;
}

.error-message {
  color: #e74c3c;
}

.btn {
  padding: 0.75rem 1.5rem;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-size: 1rem;
  transition: opacity 0.2s;
  text-decoration: none;
  display: inline-block;
}

.btn-submit {
  background-color: #27ae60;
  color: white;
  margin-right: 0.5rem;
}

.btn-submit:hover:not(:disabled) {
  opacity: 0.8;
}

.btn-submit:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.btn-cancel {
  background-color: #95a5a6;
  color: white;
}

.btn-cancel:hover {
  opacity: 0.8;
}

.omdb-section {
  margin-top: 2rem;
  padding-top: 2rem;
  border-top: 1px solid #ecf0f1;
}

.omdb-section h3 {
  margin-top: 0;
}

@media (max-width: 768px) {
  .form-container {
    grid-template-columns: 1fr;
  }

  .form-row {
    grid-template-columns: 1fr;
  }
}
</style>
