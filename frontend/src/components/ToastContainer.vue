<script setup>
import { useToastStore } from '@/stores/toastStore'

const toast = useToastStore()
</script>

<template>
  <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1100;">
    <div
      v-for="t in toast.toasts"
      :key="t.id"
      class="toast show align-items-center border-0 mb-2"
      :class="t.type === 'success' ? 'text-bg-success' : 'text-bg-danger'"
      role="alert"
    >
      <div class="d-flex">
        <div class="toast-body d-flex align-items-center gap-2">
          <i :class="t.type === 'success' ? 'bi bi-check-circle-fill' : 'bi bi-exclamation-circle-fill'"></i>
          {{ t.message }}
        </div>
        <button
          type="button"
          class="btn-close btn-close-white me-2 m-auto"
          @click="toast.remove(t.id)"
        ></button>
      </div>
    </div>
  </div>
</template>
