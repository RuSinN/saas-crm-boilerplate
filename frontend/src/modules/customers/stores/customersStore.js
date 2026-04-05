import { defineStore } from 'pinia'
import { ref } from 'vue'
import { customersService } from '../services/customersService'
import { useToastStore }    from '@/stores/toastStore'

export const useCustomersStore = defineStore('customers', () => {
  const toast = useToastStore()

  const customers = ref([])
  const total     = ref(0)
  const page      = ref(1)
  const limit     = ref(20)
  const pages     = ref(0)
  const filters   = ref({ name: '', email: '', phone: '' })
  const loading   = ref(false)
  const error     = ref(null)

  async function loadCustomers() {
    loading.value = true
    error.value   = null
    try {
      const data = await customersService.list({
        page:  page.value,
        limit: limit.value,
        name:  filters.value.name  || undefined,
        email: filters.value.email || undefined,
        phone: filters.value.phone || undefined,
      })
      customers.value = data.customers
      total.value     = data.total
      pages.value     = data.pages
    } catch (e) {
      error.value = e.message
    } finally {
      loading.value = false
    }
  }

  async function createCustomer(data) {
    try {
      const customer = await customersService.create(data)
      await loadCustomers()
      toast.success('Customer created successfully.')
      return customer
    } catch (e) {
      toast.error(e.message)
      throw e
    }
  }

  async function updateCustomer(id, data) {
    try {
      const customer = await customersService.update(id, data)
      await loadCustomers()
      toast.success('Customer updated successfully.')
      return customer
    } catch (e) {
      toast.error(e.message)
      throw e
    }
  }

  async function deleteCustomer(id) {
    try {
      await customersService.delete(id)
      if (customers.value.length === 1 && page.value > 1) {
        page.value--
      }
      await loadCustomers()
      toast.success('Customer deleted.')
    } catch (e) {
      toast.error(e.message)
      throw e
    }
  }

  function setPage(n) {
    page.value = n
    loadCustomers()
  }

  function applyFilters(f) {
    filters.value = { ...f }
    page.value    = 1
    loadCustomers()
  }

  return {
    customers, total, page, limit, pages, filters, loading, error,
    loadCustomers, createCustomer, updateCustomer, deleteCustomer, setPage, applyFilters,
  }
})
