<script setup>
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = useRouter()
const auth = useAuthStore()

function logout() {
  auth.clearToken()
  router.push({ name: 'login' })
}
</script>

<template>
  <header class="crm-topbar">
    <div class="ms-auto">
      <button class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1" @click="logout">
        <i class="bi bi-box-arrow-right"></i>
        Logout
      </button>
    </div>
  </header>
</template>
