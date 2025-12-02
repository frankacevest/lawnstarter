import { createRouter, createWebHistory } from 'vue-router'
import SearchPage from '../views/SearchPage.vue'
import PersonDetails from '../views/PersonDetails.vue'
import FilmDetails from '../views/FilmDetails.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'search',
      component: SearchPage
    },
    {
      path: '/person/:id',
      name: 'person',
      component: PersonDetails
    },
    {
      path: '/film/:id',
      name: 'film',
      component: FilmDetails
    }
  ]
})

export default router