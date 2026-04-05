import { defineStore } from 'pinia'
import { ref } from 'vue'
import { contactsService } from '../services/contactsService'
import { useToastStore }   from '@/stores/toastStore'

export const useContactsStore = defineStore('contacts', () => {
  const toast = useToastStore()

  const contacts  = ref([])
  const total     = ref(0)
  const page      = ref(1)
  const limit     = ref(20)
  const pages     = ref(0)
  const filters   = ref({ customerId: '', name: '', email: '', phone: '' })
  const loading   = ref(false)
  const error     = ref(null)

  async function loadContacts() {
    loading.value = true
    error.value   = null
    try {
      const data = await contactsService.list({
        page:       page.value,
        limit:      limit.value,
        customerId: filters.value.customerId || undefined,
        name:       filters.value.name       || undefined,
        email:      filters.value.email      || undefined,
        phone:      filters.value.phone      || undefined,
      })
      contacts.value = data.contacts
      total.value    = data.total
      pages.value    = data.pages
    } catch (e) {
      error.value = e.message
    } finally {
      loading.value = false
    }
  }

  async function createContact(data) {
    try {
      const contact = await contactsService.create(data)
      await loadContacts()
      toast.success('Contact created successfully.')
      return contact
    } catch (e) {
      toast.error(e.message)
      throw e
    }
  }

  async function updateContact(id, data) {
    try {
      const contact = await contactsService.update(id, data)
      await loadContacts()
      toast.success('Contact updated successfully.')
      return contact
    } catch (e) {
      toast.error(e.message)
      throw e
    }
  }

  async function deleteContact(id) {
    try {
      await contactsService.delete(id)
      if (contacts.value.length === 1 && page.value > 1) {
        page.value--
      }
      await loadContacts()
      toast.success('Contact deleted.')
    } catch (e) {
      toast.error(e.message)
      throw e
    }
  }

  function setPage(n) {
    page.value = n
    loadContacts()
  }

  function applyFilters(f) {
    filters.value = { ...f }
    page.value    = 1
    loadContacts()
  }

  return {
    contacts, total, page, limit, pages, filters, loading, error,
    loadContacts, createContact, updateContact, deleteContact, setPage, applyFilters,
  }
})
