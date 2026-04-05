<script setup>
defineProps({
  customers: { type: Array,   required: true },
  canWrite:  { type: Boolean, default: false },
})
defineEmits(['edit', 'delete'])
</script>

<template>
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th v-if="canWrite" class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-if="customers.length === 0">
          <td :colspan="canWrite ? 4 : 3">
            <div class="table-empty">
              <i class="bi bi-building"></i>
              <p>No customers found.</p>
            </div>
          </td>
        </tr>
        <tr v-for="customer in customers" :key="customer.id">
          <td class="fw-medium">{{ customer.name }}</td>
          <td>{{ customer.email }}</td>
          <td class="text-muted">{{ customer.phone ?? '—' }}</td>
          <td v-if="canWrite" class="text-end">
            <button class="btn btn-sm btn-outline-secondary me-1" @click="$emit('edit', customer)">
              <i class="bi bi-pencil me-1"></i>Edit
            </button>
            <button class="btn btn-sm btn-outline-danger" @click="$emit('delete', customer)">
              <i class="bi bi-trash3 me-1"></i>Delete
            </button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>
