import { api } from '@/services/api'

export const customersService = {
  list(params) {
    const query = new URLSearchParams()
    if (params.page)  query.set('page',  params.page)
    if (params.limit) query.set('limit', params.limit)
    if (params.name)  query.set('name',  params.name)
    if (params.email) query.set('email', params.email)
    if (params.phone) query.set('phone', params.phone)
    return api.get(`/api/customers?${query}`)
  },

  create(data) {
    return api.post('/api/customers', data)
  },

  update(id, data) {
    return api.put(`/api/customers/${id}`, data)
  },

  delete(id) {
    return api.delete(`/api/customers/${id}`)
  },
}
