<script setup>
import { ref, onMounted } from 'vue'
import { useUsersStore } from '../stores/usersStore'
import { useAuthStore }  from '@/stores/auth'
import UserFilters from '../components/UserFilters.vue'
import UserTable   from '../components/UserTable.vue'
import UserForm    from '../components/UserForm.vue'
import BaseModal   from '@/components/BaseModal.vue'

const store = useUsersStore()
const auth  = useAuthStore()

const showModal   = ref(false)
const editingUser = ref(null)

function openCreate() {
  editingUser.value = null
  showModal.value   = true
}

function openEdit(user) {
  editingUser.value = { ...user }
  showModal.value   = true
}

function closeModal() {
  showModal.value   = false
  editingUser.value = null
}

async function handleSubmit(payload) {
  if (editingUser.value) {
    await store.updateUser(editingUser.value.id, payload)
  } else {
    await store.createUser(payload)
  }
  closeModal()
}

const confirmDeleteId = ref(null)

function requestDelete(user) {
  confirmDeleteId.value = user.id
}

async function confirmDelete() {
  await store.deleteUser(confirmDeleteId.value)
  confirmDeleteId.value = null
}

onMounted(() => store.loadUsers())
</script>

<template>
  <div>
    <div class="page-header">
      <h1 class="page-title">Users</h1>
      <button v-if="auth.isAdmin" class="btn btn-primary d-flex align-items-center gap-2" @click="openCreate">
        <i class="bi bi-plus-lg"></i>
        New user
      </button>
    </div>

    <UserFilters :model-value="store.filters" @search="store.applyFilters" />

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
        <UserTable
          v-else
          :users="store.users"
          :can-write="auth.isAdmin"
          @edit="openEdit"
          @delete="requestDelete"
        />
      </div>
      <div class="card-footer pagination-bar">
        <small class="text-muted">
          {{ store.total }} user{{ store.total !== 1 ? 's' : '' }}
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
      :title="editingUser ? 'Edit user' : 'New user'"
      @close="closeModal"
    >
      <UserForm
        :user="editingUser"
        @submit="handleSubmit"
        @cancel="closeModal"
      />
    </BaseModal>

    <BaseModal
      :show="confirmDeleteId !== null"
      title="Delete user"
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
            <p class="mb-0 text-muted small">This user will be permanently deleted. This action cannot be undone.</p>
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
