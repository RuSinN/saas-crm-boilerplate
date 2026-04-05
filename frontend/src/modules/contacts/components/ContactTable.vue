<script setup>
defineProps({
  contacts:     { type: Array,   required: true },
  customersMap: { type: Map,     default: () => new Map() },
  canWrite:     { type: Boolean, default: false },
})
defineEmits(['edit', 'delete'])
</script>

<template>
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead>
        <tr>
          <th>Name</th>
          <th>Customer</th>
          <th>Email</th>
          <th>Phone</th>
          <th v-if="canWrite" class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-if="contacts.length === 0">
          <td :colspan="canWrite ? 5 : 4">
            <div class="table-empty">
              <i class="bi bi-person-lines-fill"></i>
              <p>No contacts found.</p>
            </div>
          </td>
        </tr>
        <tr v-for="contact in contacts" :key="contact.id">
          <td class="fw-medium">{{ contact.name }}</td>
          <td>
            <span v-if="customersMap.get(contact.customerId)" class="text-body-secondary">
              {{ customersMap.get(contact.customerId) }}
            </span>
            <code v-else class="text-muted small">{{ contact.customerId }}</code>
          </td>
          <td class="text-muted">{{ contact.email ?? '—' }}</td>
          <td class="text-muted">{{ contact.phone ?? '—' }}</td>
          <td v-if="canWrite" class="text-end">
            <button class="btn btn-sm btn-outline-secondary me-1" @click="$emit('edit', contact)">
              <i class="bi bi-pencil me-1"></i>Edit
            </button>
            <button class="btn btn-sm btn-outline-danger" @click="$emit('delete', contact)">
              <i class="bi bi-trash3 me-1"></i>Delete
            </button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>
