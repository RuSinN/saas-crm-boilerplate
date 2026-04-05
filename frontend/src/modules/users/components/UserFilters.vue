<script setup>
import { ref } from 'vue'

const props = defineProps({
  modelValue: { type: Object, required: true },
})
const emit = defineEmits(['search'])

const email = ref(props.modelValue.email ?? '')
const role  = ref(props.modelValue.role  ?? '')

function submit() {
  emit('search', { email: email.value.trim(), role: role.value.trim() })
}

function reset() {
  email.value = ''
  role.value  = ''
  emit('search', { email: '', role: '' })
}
</script>

<template>
  <form class="filter-panel" @submit.prevent="submit">
    <div class="row g-2 align-items-end">
      <div class="col-sm-4">
        <label class="form-label small fw-medium mb-1">Email</label>
        <input
          v-model="email"
          type="text"
          class="form-control form-control-sm"
          placeholder="Filter by email"
        />
      </div>
      <div class="col-sm-3">
        <label class="form-label small fw-medium mb-1">Role</label>
        <select v-model="role" class="form-select form-select-sm">
          <option value="">All roles</option>
          <option value="ROLE_ADMIN">Admin</option>
          <option value="ROLE_USER">User</option>
        </select>
      </div>
      <div class="col-auto d-flex gap-2">
        <button type="submit" class="btn btn-sm btn-primary">
          <i class="bi bi-search me-1"></i>Search
        </button>
        <button type="button" class="btn btn-sm btn-outline-secondary" @click="reset">
          Reset
        </button>
      </div>
    </div>
  </form>
</template>
