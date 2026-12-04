import { defineStore } from 'pinia'
import { api } from '@/services/api'
import type { Asset, Paginated } from '@/types'

export const useAssetStore = defineStore('assets', {
  state: () => ({
    assets: [] as Asset[],
    pagination: { current_page: 1, last_page: 1, total: 0 } as Partial<Paginated<Asset>>,
    loading: false,
  }),

  actions: {
    async fetchAssets(filters: Record<string, unknown> = {}) {
      this.loading = true
      try {
        const { data } = await api.get<Paginated<Asset>>('/assets', { params: filters })
        this.assets = data.data
        this.pagination = { current_page: data.current_page, last_page: data.last_page, total: data.total }
      } finally {
        this.loading = false
      }
    },

    async createAsset(payload: Partial<Asset>) {
      const { data } = await api.post<Asset>('/assets', payload)
      return data
    },

    async assign(assetId: number, userId: number) {
      await api.post(`/assets/${assetId}/assign`, { user_id: userId })
    },

    async unassign(assetId: number) {
      await api.post(`/assets/${assetId}/unassign`)
    },
  },
})
