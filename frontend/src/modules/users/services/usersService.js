import { api } from '@/services/api'

export const usersService = {
  list(params) {
    const query = new URLSearchParams()
    if (params.page)  query.set('page',  params.page)
    if (params.limit) query.set('limit', params.limit)
    if (params.email) query.set('email', params.email)
    if (params.role)  query.set('role',  params.role)
    return api.get(`/api/users?${query}`)
  },

  create(data) {
    return api.post('/api/users', data)
  },

  update(id, data) {
    return api.put(`/api/users/${id}`, data)
  },

  delete(id) {
    return api.delete(`/api/users/${id}`)
  },
}
