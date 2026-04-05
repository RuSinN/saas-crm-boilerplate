import { defineStore } from 'pinia'
import { ref, computed } from 'vue'

function decodePayload(token) {
  try {
    return JSON.parse(atob(token.split('.')[1].replace(/-/g, '+').replace(/_/g, '/')))
  } catch {
    return null
  }
}

export const useAuthStore = defineStore('auth', () => {
  const token = ref(localStorage.getItem('token') ?? null)

  const isAuthenticated = computed(() => token.value !== null)

  const isAdmin = computed(() => {
    if (!token.value) return false
    const payload = decodePayload(token.value)
    return Array.isArray(payload?.roles) && payload.roles.includes('ROLE_ADMIN')
  })

  function setToken(newToken) {
    token.value = newToken
    localStorage.setItem('token', newToken)
  }

  function clearToken() {
    token.value = null
    localStorage.removeItem('token')
  }

  return { token, isAuthenticated, isAdmin, setToken, clearToken }
})
