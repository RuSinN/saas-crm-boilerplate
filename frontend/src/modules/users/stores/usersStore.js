import { defineStore } from 'pinia'
import { ref } from 'vue'
import { usersService }  from '../services/usersService'
import { useToastStore } from '@/stores/toastStore'

export const useUsersStore = defineStore('users', () => {
  const toast = useToastStore()

  const users   = ref([])
  const total   = ref(0)
  const page    = ref(1)
  const limit   = ref(20)
  const pages   = ref(0)
  const filters = ref({ email: '', role: '' })
  const loading = ref(false)
  const error   = ref(null)

  async function loadUsers() {
    loading.value = true
    error.value   = null
    try {
      const data = await usersService.list({
        page:  page.value,
        limit: limit.value,
        email: filters.value.email || undefined,
        role:  filters.value.role  || undefined,
      })
      users.value = data.users
      total.value = data.total
      pages.value = data.pages
    } catch (e) {
      error.value = e.message
    } finally {
      loading.value = false
    }
  }

  async function createUser(data) {
    try {
      const user = await usersService.create(data)
      await loadUsers()
      toast.success('User created successfully.')
      return user
    } catch (e) {
      toast.error(e.message)
      throw e
    }
  }

  async function updateUser(id, data) {
    try {
      const user = await usersService.update(id, data)
      await loadUsers()
      toast.success('User updated successfully.')
      return user
    } catch (e) {
      toast.error(e.message)
      throw e
    }
  }

  async function deleteUser(id) {
    try {
      await usersService.delete(id)
      if (users.value.length === 1 && page.value > 1) {
        page.value--
      }
      await loadUsers()
      toast.success('User deleted.')
    } catch (e) {
      toast.error(e.message)
      throw e
    }
  }

  function setPage(n) {
    page.value = n
    loadUsers()
  }

  function applyFilters(f) {
    filters.value = { ...f }
    page.value    = 1
    loadUsers()
  }

  return {
    users, total, page, limit, pages, filters, loading, error,
    loadUsers, createUser, updateUser, deleteUser, setPage, applyFilters,
  }
})
