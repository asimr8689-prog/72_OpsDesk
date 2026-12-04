import { defineStore } from 'pinia'
import { api } from '@/services/api'
import type { User } from '@/types'

interface AuthState {
  user: User | null
  token: string | null
}

export const useAuthStore = defineStore('auth', {
  state: (): AuthState => ({
    user: null,
    token: localStorage.getItem('opsdesk_token'),
  }),

  getters: {
    isAuthenticated: (state) => Boolean(state.token && state.user),
    isAdmin: (state) => state.user?.role === 'admin',
    isItStaff: (state) => state.user?.role === 'it_staff',
    canManageTickets: (state) => state.user?.role === 'admin' || state.user?.role === 'it_staff',
  },

  actions: {
    async login(email: string, password: string) {
      const { data } = await api.post('/login', { email, password })
      this.token = data.token
      this.user = data.user
      localStorage.setItem('opsdesk_token', data.token)
    },

    async logout() {
      try {
        await api.post('/logout')
      } finally {
        this.token = null
        this.user = null
        localStorage.removeItem('opsdesk_token')
      }
    },

    async fetchMe() {
      const { data } = await api.get('/me')
      this.user = data
      return data
    },
  },
})
