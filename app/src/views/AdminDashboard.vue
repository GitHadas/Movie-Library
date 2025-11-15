<template>
  <div class="admin-container">
    <nav class="admin-nav">
      <h1>Admin Dashboard</h1>
      <div class="nav-links">
        <router-link to="/admin/movies" :class="{ active: $route.path === '/admin/movies' }">Movies List</router-link>
        <router-link to="/admin/movies/create" :class="{ active: $route.path === '/admin/movies/create' }">Create Movie</router-link>
        <router-link to="/" class="back-link">← Back to Catalog</router-link>
      </div>
    </nav>
    <main>
      <router-view />
    </main>
  </div>
</template>

<script setup>
</script>

<style scoped>
.admin-container {
  display: flex;
  height: 100vh;
  background-color: #f5f5f5;
}

.admin-nav {
  width: 250px;
  background-color: #2c3e50;
  color: white;
  padding: 2rem;
  box-shadow: 2px 0 4px rgba(0, 0, 0, 0.1);
}

.admin-nav h1 {
  margin-top: 0;
  margin-bottom: 2rem;
  font-size: 1.5rem;
}

.nav-links {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.nav-links a {
  color: #ecf0f1;
  text-decoration: none;
  padding: 0.75rem 1rem;
  border-radius: 4px;
  transition: background-color 0.2s;
}

.nav-links a:hover {
  background-color: #34495e;
}

.nav-links a.active {
  background-color: #3498db;
}

.nav-links a.back-link {
  margin-top: auto;
  background-color: #7f8c8d;
}

main {
  flex: 1;
  padding: 2rem;
  overflow-y: auto;
}
</style>
