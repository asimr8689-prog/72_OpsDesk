import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/login', name: 'login', component: () => import('@/views/LoginView.vue'), meta: { guestOnly: true } },
    { path: '/', name: 'dashboard', component: () => import('@/views/DashboardView.vue'), meta: { requiresAuth: true } },
    { path: '/tickets', name: 'tickets', component: () => import('@/views/TicketsView.vue'), meta: { requiresAuth: true } },
    { path: '/tickets/new', name: 'ticket-create', component: () => import('@/views/TicketCreateView.vue'), meta: { requiresAuth: true } },
    { path: '/tickets/:id', name: 'ticket-detail', component: () => import('@/views/TicketDetailView.vue'), meta: { requiresAuth: true }, props: true },
    { path: '/assets', name: 'assets', component: () => import('@/views/AssetsView.vue'), meta: { requiresAuth: true, roles: ['admin', 'it_staff'] } },
    { path: '/assets/:id', name: 'asset-detail', component: () => import('@/views/AssetDetailView.vue'), meta: { requiresAuth: true, roles: ['admin', 'it_staff'] }, props: true },
    { path: '/admin/users', name: 'admin-users', component: () => import('@/views/admin/UsersView.vue'), meta: { requiresAuth: true, roles: ['admin'] } },
    { path: '/admin/departments', name: 'admin-departments', component: () => import('@/views/admin/DepartmentsView.vue'), meta: { requiresAuth: true, roles: ['admin'] } },
    { path: '/admin/categories', name: 'admin-categories', component: () => import('@/views/admin/CategoriesView.vue'), meta: { requiresAuth: true, roles: ['admin'] } },
    { path: '/:pathMatch(.*)*', redirect: '/' },
  ],
})

router.beforeEach(async (to) => {
  const auth = useAuthStore()

  if (auth.token && !auth.user) {
    try {
      await auth.fetchMe()
    } catch {
      auth.$reset()
    }
  }

  if (to.meta.requiresAuth && !auth.isAuthenticated) {
    return { name: 'login' }
  }

  if (to.meta.guestOnly && auth.isAuthenticated) {
    return { name: 'dashboard' }
  }

  const allowedRoles = to.meta.roles as string[] | undefined
  if (allowedRoles && auth.user && !allowedRoles.includes(auth.user.role)) {
    return { name: 'dashboard' }
  }

  return true
})

export default router
