<script setup>
import { ref, onMounted } from 'vue'
import { useCustomersStore } from '../stores/customersStore'
import { useAuthStore }      from '@/stores/auth'
import CustomerFilters from '../components/CustomerFilters.vue'
import CustomerTable   from '../components/CustomerTable.vue'
import CustomerForm    from '../components/CustomerForm.vue'
import BaseModal       from '@/components/BaseModal.vue'

const store = useCustomersStore()
const auth  = useAuthStore()

const showModal       = ref(false)
const editingCustomer = ref(null)

function openCreate() {
  editingCustomer.value = null
  showModal.value       = true
}

function openEdit(customer) {
  editingCustomer.value = { ...customer }
  showModal.value       = true
}

function closeModal() {
  showModal.value       = false
  editingCustomer.value = null
}

async function handleSubmit(payload) {
  if (editingCustomer.value) {
    await store.updateCustomer(editingCustomer.value.id, payload)
  } else {
    await store.createCustomer(payload)
  }
  closeModal()
}

const confirmDeleteId = ref(null)

function requestDelete(customer) {
  confirmDeleteId.value = customer.id
}

async function confirmDelete() {
  await store.deleteCustomer(confirmDeleteId.value)
  confirmDeleteId.value = null
}

onMounted(() => store.loadCustomers())
</script>

<template>
  <div>
    <div class="page-header">
      <h1 class="page-title">Customers</h1>
      <button v-if="auth.isAdmin" class="btn btn-primary d-flex align-items-center gap-2" @click="openCreate">
        <i class="bi bi-plus-lg"></i>
        New customer
      </button>
    </div>

    <CustomerFilters :model-value="store.filters" @search="store.applyFilters" />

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
        <CustomerTable
          v-else
          :customers="store.customers"
          :can-write="auth.isAdmin"
          @edit="openEdit"
          @delete="requestDelete"
        />
      </div>
      <div class="card-footer pagination-bar">
        <small class="text-muted">
          {{ store.total }} customer{{ store.total !== 1 ? 's' : '' }}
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
      :title="editingCustomer ? 'Edit customer' : 'New customer'"
      @close="closeModal"
    >
      <CustomerForm
        :customer="editingCustomer"
        @submit="handleSubmit"
        @cancel="closeModal"
      />
    </BaseModal>

    <BaseModal
      :show="confirmDeleteId !== null"
      title="Delete customer"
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
            <p class="mb-0 text-muted small">This customer will be permanently deleted. This action cannot be undone.</p>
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
