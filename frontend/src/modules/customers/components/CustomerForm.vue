<script setup>
import { ref, watch } from 'vue'

const props = defineProps({
  customer: { type: Object, default: null },
})
const emit = defineEmits(['submit', 'cancel'])

const name   = ref(props.customer?.name  ?? '')
const email  = ref(props.customer?.email ?? '')
const phone  = ref(props.customer?.phone ?? '')
const error  = ref(null)
const saving = ref(false)

watch(() => props.customer, (c) => {
  name.value  = c?.name  ?? ''
  email.value = c?.email ?? ''
  phone.value = c?.phone ?? ''
  error.value = null
})

async function submit() {
  error.value  = null
  saving.value = true

  const payload = {
    name:  name.value.trim(),
    email: email.value.trim(),
  }
  if (phone.value.trim()) {
    payload.phone = phone.value.trim()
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
        <label class="form-label fw-medium" for="customer-name">
          Name <span class="text-danger">*</span>
        </label>
        <input
          id="customer-name"
          v-model="name"
          type="text"
          class="form-control"
          required
        />
      </div>

      <div class="mb-3">
        <label class="form-label fw-medium" for="customer-email">
          Email <span class="text-danger">*</span>
        </label>
        <input
          id="customer-email"
          v-model="email"
          type="email"
          class="form-control"
          required
        />
      </div>

      <div class="mb-1">
        <label class="form-label fw-medium" for="customer-phone">
          Phone <span class="text-muted fw-normal small ms-1">(optional)</span>
        </label>
        <input
          id="customer-phone"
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
        {{ saving ? 'Saving…' : (customer ? 'Save changes' : 'Create customer') }}
      </button>
    </div>
  </form>
</template>
