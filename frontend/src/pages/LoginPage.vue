<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { api, ApiError } from '@/services/api'

const router = useRouter()
const auth = useAuthStore()

const email = ref('')
const password = ref('')
const error = ref(null)
const loading = ref(false)

async function submit() {
  error.value = null
  loading.value = true

  try {
    const data = await api.post('/api/login', {
      email: email.value,
      password: password.value,
    })
    auth.setToken(data.token)
    router.push({ name: 'dashboard' })
  } catch (e) {
    error.value = e instanceof ApiError ? e.message : 'Login failed.'
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="login-page">
    <div class="login-card">
      <div class="login-brand">
        <div>
          <span class="brand-name">CRM</span>
          <span class="brand-badge">SaaS</span>
        </div>
        <p class="brand-tagline">Sign in to your workspace</p>
      </div>

      <div v-if="error" class="alert alert-danger py-2 mb-3 d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-circle-fill"></i>
        {{ error }}
      </div>

      <form @submit.prevent="submit">
        <div class="mb-3">
          <label class="form-label fw-medium" for="login-email">Email address</label>
          <input
            id="login-email"
            v-model="email"
            type="email"
            class="form-control"
            autocomplete="email"
            placeholder="you@example.com"
            required
          />
        </div>
        <div class="mb-4">
          <label class="form-label fw-medium" for="login-password">Password</label>
          <input
            id="login-password"
            v-model="password"
            type="password"
            class="form-control"
            autocomplete="current-password"
            required
          />
        </div>
        <button type="submit" class="btn btn-primary w-100" :disabled="loading">
          <span v-if="loading">
            <span class="spinner-border spinner-border-sm me-1" role="status"></span>
            Signing in…
          </span>
          <span v-else>Sign in</span>
        </button>
      </form>
    </div>
  </div>
</template>
