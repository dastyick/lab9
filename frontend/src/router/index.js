import { createRouter, createWebHistory } from 'vue-router'
import HomePage from '../views/HomePage.vue'
import AlbumPage from '../views/AlbumPage.vue'
import InterestsPage from '../views/InterestsPage.vue'
import ContactPage from '../views/ContactPage.vue'
import TestPage from '../views/TestPage.vue'
import HistoryPage from '../views/HistoryPage.vue'

const routes = [
  {
    path: '/',
    name: 'Home',
    component: HomePage
  },
  {
    path: '/album',
    name: 'Album',
    component: AlbumPage
  },
  {
    path: '/interests',
    name: 'Interests',
    component: InterestsPage
  },
  {
    path: '/contact',
    name: 'Contact',
    component: ContactPage
  },
  {
    path: '/test',
    name: 'Test',
    component: TestPage
  },
  {
    path: '/history',
    name: 'History',
    component: HistoryPage
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior(to, from, savedPosition) {
    if (savedPosition) {
      return savedPosition
    } else {
      return { top: 0 }
    }
  }
})

export default router
