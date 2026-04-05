import { defineStore } from 'pinia'
import { ref } from 'vue'
import { usersService }     from '@/modules/users/services/usersService'
import { customersService } from '@/modules/customers/services/customersService'
import { contactsService }  from '@/modules/contacts/services/contactsService'

export const useDashboardStore = defineStore('dashboard', () => {
  const loading = ref(false)
  const error   = ref(null)

  const totalUsers     = ref(null)
  const totalCustomers = ref(null)
  const totalContacts  = ref(null)

  const recentCustomers = ref([])
  const recentContacts  = ref([])

  async function load() {
    loading.value = true
    error.value   = null
    try {
      const [users, customers, contacts] = await Promise.all([
        usersService.list({ page: 1, limit: 1 }),
        customersService.list({ page: 1, limit: 5 }),
        contactsService.list({ page: 1, limit: 5 }),
      ])
      totalUsers.value      = users.total
      totalCustomers.value  = customers.total
      totalContacts.value   = contacts.total
      recentCustomers.value = customers.customers
      recentContacts.value  = contacts.contacts
    } catch (e) {
      error.value = e.message ?? 'Failed to load dashboard data.'
    } finally {
      loading.value = false
    }
  }

  return {
    loading,
    error,
    totalUsers,
    totalCustomers,
    totalContacts,
    recentCustomers,
    recentContacts,
    load,
  }
})
