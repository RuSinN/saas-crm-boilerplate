<script setup>
import { ref } from 'vue'

const props = defineProps({
  modelValue: { type: Object, required: true },
  customers:  { type: Array,  default: () => [] },
})
const emit = defineEmits(['search'])

const customerId = ref(props.modelValue.customerId ?? '')
const name       = ref(props.modelValue.name       ?? '')
const email      = ref(props.modelValue.email      ?? '')
const phone      = ref(props.modelValue.phone      ?? '')

function submit() {
  emit('search', {
    customerId: customerId.value.trim(),
    name:       name.value.trim(),
    email:      email.value.trim(),
    phone:      phone.value.trim(),
  })
}

function reset() {
  customerId.value = ''
  name.value       = ''
  email.value      = ''
  phone.value      = ''
  emit('search', { customerId: '', name: '', email: '', phone: '' })
}
</script>

<template>
  <form class="filter-panel" @submit.prevent="submit">
    <div class="row g-2 align-items-end">
      <div class="col-sm-3">
        <label class="form-label small fw-medium mb-1">Customer</label>
        <select v-model="customerId" class="form-select form-select-sm">
          <option value="">All customers</option>
          <option v-for="c in customers" :key="c.id" :value="c.id">{{ c.name }}</option>
        </select>
      </div>
      <div class="col-sm-2">
        <label class="form-label small fw-medium mb-1">Name</label>
        <input
          v-model="name"
          type="text"
          class="form-control form-control-sm"
          placeholder="Name"
        />
      </div>
      <div class="col-sm-2">
        <label class="form-label small fw-medium mb-1">Email</label>
        <input
          v-model="email"
          type="text"
          class="form-control form-control-sm"
          placeholder="Email"
        />
      </div>
      <div class="col-sm-2">
        <label class="form-label small fw-medium mb-1">Phone</label>
        <input
          v-model="phone"
          type="text"
          class="form-control form-control-sm"
          placeholder="Phone"
        />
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
