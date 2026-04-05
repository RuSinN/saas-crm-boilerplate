<script setup>
import { ref, watch } from 'vue'

const props = defineProps({
  user: { type: Object, default: null },
})
const emit = defineEmits(['submit', 'cancel'])

const isEdit = props.user !== null

const email    = ref(props.user?.email    ?? '')
const password = ref('')
const roles    = ref(props.user?.roles ?? ['ROLE_USER'])
const error    = ref(null)
const saving   = ref(false)

watch(() => props.user, (u) => {
  email.value    = u?.email    ?? ''
  password.value = ''
  roles.value    = u?.roles    ?? ['ROLE_USER']
  error.value    = null
})

function toggleRole(role) {
  if (roles.value.includes(role)) {
    if (role === 'ROLE_USER') return
    roles.value = roles.value.filter(r => r !== role)
  } else {
    roles.value = [...roles.value, role]
  }
}

async function submit() {
  error.value  = null
  saving.value = true

  const payload = { email: email.value.trim(), roles: roles.value }
  if (password.value) {
    payload.password = password.value
  } else if (!isEdit) {
    error.value  = 'Password is required.'
    saving.value = false
    return
  }

  try {
    await emit('submit', payload)
  } catch (e) {
    error.value = e.message
  } finally {
    saving.value = false
  }
}
</script>

<template>
  <form @submit.prevent="submit">
    <div class="modal-body">
      <div v-if="error" class="alert alert-danger py-2 d-flex align-items-center gap-2 mb-3">
        <i class="bi bi-exclamation-circle-fill"></i>
        {{ error }}
      </div>

      <div class="mb-3">
        <label class="form-label fw-medium" for="user-email">
          Email <span class="text-danger">*</span>
        </label>
        <input
          id="user-email"
          v-model="email"
          type="email"
          class="form-control"
          required
        />
      </div>

      <div class="mb-3">
        <label class="form-label fw-medium" for="user-password">
          Password
          <span v-if="!isEdit" class="text-danger">*</span>
          <span v-else class="text-muted fw-normal small ms-1">(leave blank to keep current)</span>
        </label>
        <input
          id="user-password"
          v-model="password"
          type="password"
          class="form-control"
          autocomplete="new-password"
        />
      </div>

      <div class="mb-1">
        <label class="form-label fw-medium">Roles</label>
        <div class="d-flex gap-4">
          <div class="form-check">
            <input
              id="role-user"
              class="form-check-input"
              type="checkbox"
              :checked="roles.includes('ROLE_USER')"
              disabled
            />
            <label class="form-check-label" for="role-user">User</label>
          </div>
          <div class="form-check">
            <input
              id="role-admin"
              class="form-check-input"
              type="checkbox"
              :checked="roles.includes('ROLE_ADMIN')"
              @change="toggleRole('ROLE_ADMIN')"
            />
            <label class="form-check-label" for="role-admin">Admin</label>
          </div>
        </div>
      </div>
    </div>

    <div class="modal-footer">
      <button type="button" class="btn btn-outline-secondary btn-sm" @click="$emit('cancel')">
        Cancel
      </button>
      <button type="submit" class="btn btn-primary btn-sm" :disabled="saving">
        {{ saving ? 'Saving…' : (isEdit ? 'Save changes' : 'Create user') }}
      </button>
    </div>
  </form>
</template>
