<script setup>
import { ref, watch } from 'vue'

const props = defineProps({
  contact:   { type: Object, default: null },
  customers: { type: Array,  default: () => [] },
})
const emit = defineEmits(['submit', 'cancel'])

const customerId = ref(props.contact?.customerId ?? '')
const name       = ref(props.contact?.name       ?? '')
const email      = ref(props.contact?.email      ?? '')
const phone      = ref(props.contact?.phone      ?? '')
const error      = ref(null)
const saving     = ref(false)

watch(() => props.contact, (c) => {
  customerId.value = c?.customerId ?? ''
  name.value       = c?.name       ?? ''
  email.value      = c?.email      ?? ''
  phone.value      = c?.phone      ?? ''
  error.value      = null
})

async function submit() {
  error.value  = null
  saving.value = true

  const payload = {
    customerId: customerId.value,
    name:       name.value.trim(),
  }
  if (email.value.trim()) payload.email = email.value.trim()
  if (phone.value.trim()) payload.phone = phone.value.trim()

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
        <label class="form-label fw-medium" for="contact-customer">
          Customer <span class="text-danger">*</span>
        </label>
        <select
          id="contact-customer"
          v-model="customerId"
          class="form-select"
          required
        >
          <option value="" disabled>Select a customer…</option>
          <option v-for="c in customers" :key="c.id" :value="c.id">
            {{ c.name }}
          </option>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label fw-medium" for="contact-name">
          Name <span class="text-danger">*</span>
        </label>
        <input
          id="contact-name"
          v-model="name"
          type="text"
          class="form-control"
          required
        />
      </div>

      <div class="mb-3">
        <label class="form-label fw-medium" for="contact-email">
          Email <span class="text-muted fw-normal small ms-1">(optional)</span>
        </label>
        <input
          id="contact-email"
          v-model="email"
          type="email"
          class="form-control"
        />
      </div>

      <div class="mb-1">
        <label class="form-label fw-medium" for="contact-phone">
          Phone <span class="text-muted fw-normal small ms-1">(optional)</span>
        </label>
        <input
          id="contact-phone"
          v-model="phone"
          type="text"
          class="form-control"
        />
      </div>
    </div>

    <div class="modal-footer">
      <button type="button" class="btn btn-outline-secondary btn-sm" @click="$emit('cancel')">
        Cancel
      </button>
      <button type="submit" class="btn btn-primary btn-sm" :disabled="saving">
        {{ saving ? 'Saving…' : (contact ? 'Save changes' : 'Create contact') }}
      </button>
    </div>
  </form>
</template>
