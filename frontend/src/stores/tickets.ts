import { defineStore } from 'pinia'
import { api } from '@/services/api'
import type { Paginated, Ticket, TicketCategory } from '@/types'

interface TicketFilters {
  status?: string
  priority?: string
  search?: string
  page?: number
}

export const useTicketStore = defineStore('tickets', {
  state: () => ({
    tickets: [] as Ticket[],
    categories: [] as TicketCategory[],
    pagination: { current_page: 1, last_page: 1, total: 0 } as Partial<Paginated<Ticket>>,
    loading: false,
  }),

  actions: {
    async fetchTickets(filters: TicketFilters = {}) {
      this.loading = true
      try {
        const { data } = await api.get<Paginated<Ticket>>('/tickets', { params: filters })
        this.tickets = data.data
        this.pagination = { current_page: data.current_page, last_page: data.last_page, total: data.total }
      } finally {
        this.loading = false
      }
    },

    async fetchCategories() {
      const { data } = await api.get<TicketCategory[]>('/ticket-categories')
      this.categories = data
    },

    async createTicket(payload: Partial<Ticket>) {
      const { data } = await api.post<Ticket>('/tickets', payload)
      return data
    },

    async updateTicket(id: number, payload: Partial<Ticket>) {
      const { data } = await api.put<Ticket>(`/tickets/${id}`, payload)
      return data
    },

    async addComment(ticketId: number, body: string, isInternal: boolean) {
      const { data } = await api.post(`/tickets/${ticketId}/comments`, { body, is_internal: isInternal })
      return data
    },
  },
})
