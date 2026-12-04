import { describe, it, expect, beforeEach, vi } from 'vitest'
import { createPinia, setActivePinia } from 'pinia'
import { useAuthStore } from '@/stores/auth'
import { api } from '@/services/api'

vi.mock('@/services/api', () => ({
  api: { post: vi.fn(), get: vi.fn() },
}))

describe('auth store', () => {
  beforeEach(() => {
    setActivePinia(createPinia())
    localStorage.clear()
    vi.clearAllMocks()
  })

  it('stores the token and user after a successful login', async () => {
    const user = { id: 1, name: 'Ada Admin', email: 'admin@opsdesk.test', role: 'admin', department_id: null, job_title: null, is_active: true }
    vi.mocked(api.post).mockResolvedValue({ data: { token: 'test-token', user } })

    const store = useAuthStore()
    await store.login('admin@opsdesk.test', 'password')

    expect(store.token).toBe('test-token')
    expect(store.user).toEqual(user)
    expect(localStorage.getItem('opsdesk_token')).toBe('test-token')
  })

  it('exposes role-based getters', () => {
    const store = useAuthStore()
    store.user = { id: 1, name: 'Ian', email: 'i@opsdesk.test', role: 'it_staff', department_id: null, job_title: null, is_active: true }
    store.token = 'x'

    expect(store.isAuthenticated).toBe(true)
    expect(store.isAdmin).toBe(false)
    expect(store.canManageTickets).toBe(true)
  })

  it('clears state on logout', async () => {
    vi.mocked(api.post).mockResolvedValue({})
    const store = useAuthStore()
    store.token = 'x'
    store.user = { id: 1, name: 'Ian', email: 'i@opsdesk.test', role: 'employee', department_id: null, job_title: null, is_active: true }

    await store.logout()

    expect(store.token).toBeNull()
    expect(store.user).toBeNull()
    expect(localStorage.getItem('opsdesk_token')).toBeNull()
  })
})
