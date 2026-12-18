import { createRouter, createWebHistory } from 'vue-router'
import Login from '../components/Login.vue'
import StudentView from '../components/StudentView.vue'
import ClubBoardView from '../components/ClubBoardView.vue'
import CtsvView from '../components/CtsvView.vue'
import Clubs from '../components/Clubs.vue'

const getHomeByRole = () => {
  try {
    const saved = localStorage.getItem('user')
    if (!saved) return '/login'
    const user = JSON.parse(saved)
    if (user?.role === 'Manager') return '/ctsv'
    if (user?.role === 'ClubBoard') return '/club-board'
    return '/student'
  } catch {
    return '/login'
  }
}

const routes = [
  { path: '/', redirect: '/login' },
  { path: '/login', name: 'Login', component: Login },
  {
    path: '/student',
    name: 'StudentView',
    component: StudentView,
    meta: { requiresAuth: true }
  },
  {
    path: '/club-board',
    name: 'ClubBoardView',
    component: ClubBoardView,
    meta: { requiresAuth: true }
  },
  {
    path: '/ctsv',
    name: 'CtsvView',
    component: CtsvView,
    meta: { requiresAuth: true }
  },
  {
    path: '/clubs',
    name: 'Clubs',
    component: Clubs,
    meta: { requiresAuth: true }
  },
  { path: '/:pathMatch(.*)*', redirect: '/login' }
]

const router = createRouter({
  history: createWebHistory(),
  routes
})

router.beforeEach((to) => {
  const token = localStorage.getItem('auth_token')

  if (to.meta.requiresAuth && !token) {
    return '/login'
  }

  if (to.path === '/login' && token) {
    return getHomeByRole()
  }

  return true
})

export default router