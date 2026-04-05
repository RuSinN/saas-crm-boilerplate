<script setup>
defineProps({
  users:    { type: Array,   required: true },
  canWrite: { type: Boolean, default: false },
})
defineEmits(['edit', 'delete'])
</script>

<template>
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead>
        <tr>
          <th>Email</th>
          <th>Roles</th>
          <th v-if="canWrite" class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-if="users.length === 0">
          <td :colspan="canWrite ? 3 : 2">
            <div class="table-empty">
              <i class="bi bi-people"></i>
              <p>No users found.</p>
            </div>
          </td>
        </tr>
        <tr v-for="user in users" :key="user.id">
          <td>{{ user.email }}</td>
          <td>
            <span
              v-for="role in user.roles"
              :key="role"
              class="badge me-1"
              :class="role === 'ROLE_ADMIN' ? 'text-bg-danger' : 'text-bg-secondary'"
            >
              {{ role.replace('ROLE_', '') }}
            </span>
          </td>
          <td v-if="canWrite" class="text-end">
            <button class="btn btn-sm btn-outline-secondary me-1" @click="$emit('edit', user)">
              <i class="bi bi-pencil me-1"></i>Edit
            </button>
            <button class="btn btn-sm btn-outline-danger" @click="$emit('delete', user)">
              <i class="bi bi-trash3 me-1"></i>Delete
            </button>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>
