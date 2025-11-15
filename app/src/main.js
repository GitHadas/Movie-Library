import { createApp } from 'vue'
import App from './App.vue'
import { createRouter, createWebHistory } from 'vue-router'

import HomePage from './views/HomePage.vue'
import MovieDetails from './views/MovieDetails.vue'
import AdminDashboard from './views/AdminDashboard.vue'
import MoviesList from './views/MoviesList.vue'
import MovieForm from './views/MovieForm.vue'

const routes = [
    { path: '/', component: HomePage },
    { path: '/movie/:uuid', component: MovieDetails },
    {
        path: '/admin',
        component: AdminDashboard,
        children: [
            { path: 'movies', component: MoviesList },
            { path: 'movies/create', component: MovieForm },
            { path: 'movies/:uuid/edit', component: MovieForm },
        ],
    },
]

const router = createRouter({
    history: createWebHistory(),
    routes,
})

createApp(App).use(router).mount('#app')
