<script setup>
import { ref, onMounted } from 'vue'
import { useContactsStore } from '../stores/contactsStore'
import { useAuthStore }     from '@/stores/auth'
import { customersService } from '@/modules/customers/services/customersService'
import ContactFilters from '../components/ContactFilters.vue'
import ContactTable   from '../components/ContactTable.vue'
import ContactForm    from '../components/ContactForm.vue'
import BaseModal      from '@/components/BaseModal.vue'

const store = useContactsStore()
const auth  = useAuthStore()

const customers    = ref([])
const customersMap = ref(new Map())

async function loadCustomers() {
  try {
    const data = await customersService.list({ page: 1, limit: 100 })
    customers.value    = data.customers
    customersMap.value = new Map(data.customers.map(c => [c.id, c.name]))
  } catch {
    // Non-critical: table falls back to showing the raw ID
  }
}

const showModal      = ref(false)
const editingContact = ref(null)

function openCreate() {
  editingContact.value = null
  showModal.value      = true
}

function openEdit(contact) {
  editingContact.value = { ...contact }
  showModal.value      = true
}

function closeModal() {
  showModal.value      = false
  editingContact.value = null
}

async function handleSubmit(payload) {
  if (editingContact.value) {
    await store.updateContact(editingContact.value.id, payload)
  } else {
    await store.createContact(payload)
  }
  closeModal()
}

const confirmDeleteId = ref(null)

function requestDelete(contact) {
  confirmDeleteId.value = contact.id
}

async function confirmDelete() {
  await store.deleteContact(confirmDeleteId.value)
  confirmDeleteId.value = null
}

onMounted(() => {
  store.loadContacts()
  loadCustomers()
})
</script>

<template>
  <div>
    <div class="page-header">
      <h1 class="page-title">Contacts</h1>
      <button v-if="auth.isAdmin" class="btn btn-primary d-flex align-items-center gap-2" @click="openCreate">
        <i class="bi bi-plus-lg"></i>
        New contact
      </button>
    </div>

    <ContactFilters :model-value="store.filters" :customers="customers" @search="store.applyFilters" />

    <div v-if="store.error" class="alert alert-danger d-flex align-items-center gap-2">
      <i class="bi bi-exclamation-circle-fill"></i>
      {{ store.error }}
    </div>

    <div class="card">
      <div class="card-body p-0">
        <div v-if="store.loading" class="text-center py-5 text-muted">
          <span class="spinner-border spinner-border-sm me-2" role="status"></span>
          Loading…
        </div>
        <ContactTable
          v-else
          :contacts="store.contacts"
          :customers-map="customersMap"
          :can-write="auth.isAdmin"
          @edit="openEdit"
          @delete="requestDelete"
        />
      </div>
      <div class="card-footer pagination-bar">
        <small class="text-muted">
          {{ store.total }} contact{{ store.total !== 1 ? 's' : '' }}
        </small>
        <div v-if="store.pages > 1" class="d-flex align-items-center gap-1">
          <button
            class="btn btn-sm btn-outline-secondary"
            :disabled="store.page <= 1"
            @click="store.setPage(store.page - 1)"
          >
            <i class="bi bi-chevron-left"></i>
          </button>
          <span class="px-2 text-muted small">{{ store.page }} / {{ store.pages }}</span>
          <button
            class="btn btn-sm btn-outline-secondary"
            :disabled="store.page >= store.pages"
            @click="store.setPage(store.page + 1)"
          >
            <i class="bi bi-chevron-right"></i>
          </button>
        </div>
        <div v-else></div>
      </div>
    </div>

    <BaseModal
      :show="showModal"
      :title="editingContact ? 'Edit contact' : 'New contact'"
      @close="closeModal"
    >
      <ContactForm
        :contact="editingContact"
        :customers="customers"
        @submit="handleSubmit"
        @cancel="closeModal"
      />
    </BaseModal>

    <BaseModal
      :show="confirmDeleteId !== null"
      title="Delete contact"
      size="sm"
      @close="confirmDeleteId = null"
    >
      <div class="modal-body">
        <div class="d-flex gap-3 align-items-start">
          <div class="text-danger mt-1">
            <i class="bi bi-trash3-fill fs-5"></i>
          </div>
          <div>
            <p class="mb-1 fw-medium">Are you sure?</p>
            <p class="mb-0 text-muted small">This contact will be permanently deleted. This action cannot be undone.</p>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-outline-secondary btn-sm" @click="confirmDeleteId = null">Cancel</button>
        <button class="btn btn-danger btn-sm" @click="confirmDelete">Delete</button>
      </div>
    </BaseModal>
  </div>
</template>
