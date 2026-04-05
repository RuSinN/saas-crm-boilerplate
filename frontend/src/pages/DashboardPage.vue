<script setup>
import { onMounted } from 'vue'
import { useDashboardStore } from '@/stores/dashboardStore'

const store = useDashboardStore()

onMounted(() => store.load())
</script>

<template>
  <div>
    <div class="page-header">
      <h1 class="page-title">Dashboard</h1>
    </div>

    <div v-if="store.error" class="alert alert-danger d-flex align-items-center gap-2 mb-4">
      <i class="bi bi-exclamation-circle-fill"></i>
      {{ store.error }}
    </div>

    <!-- Metric cards -->
    <div class="row g-3 mb-4">
      <div class="col-sm-6 col-lg-4">
        <div class="stat-card">
          <div class="d-flex align-items-start justify-content-between mb-3">
            <div class="stat-icon" style="background: #eff6ff; color: #3b82f6;">
              <i class="bi bi-people-fill"></i>
            </div>
          </div>
          <p class="stat-label mb-1">Users</p>
          <p class="stat-value">
            <span v-if="store.loading" class="placeholder-glow"><span class="placeholder col-3"></span></span>
            <span v-else>{{ store.totalUsers ?? '—' }}</span>
          </p>
        </div>
      </div>
      <div class="col-sm-6 col-lg-4">
        <div class="stat-card">
          <div class="d-flex align-items-start justify-content-between mb-3">
            <div class="stat-icon" style="background: #f0fdf4; color: #22c55e;">
              <i class="bi bi-building-fill"></i>
            </div>
          </div>
          <p class="stat-label mb-1">Customers</p>
          <p class="stat-value">
            <span v-if="store.loading" class="placeholder-glow"><span class="placeholder col-3"></span></span>
            <span v-else>{{ store.totalCustomers ?? '—' }}</span>
          </p>
        </div>
      </div>
      <div class="col-sm-6 col-lg-4">
        <div class="stat-card">
          <div class="d-flex align-items-start justify-content-between mb-3">
            <div class="stat-icon" style="background: #fdf4ff; color: #a855f7;">
              <i class="bi bi-person-lines-fill"></i>
            </div>
          </div>
          <p class="stat-label mb-1">Contacts</p>
          <p class="stat-value">
            <span v-if="store.loading" class="placeholder-glow"><span class="placeholder col-3"></span></span>
            <span v-else>{{ store.totalContacts ?? '—' }}</span>
          </p>
        </div>
      </div>
    </div>

    <!-- Recent activity -->
    <div class="row g-3">
      <div class="col-lg-6">
        <div class="card h-100">
          <div class="card-header d-flex align-items-center gap-2">
            <i class="bi bi-building text-success"></i>
            <span class="fw-medium">Recent Customers</span>
          </div>
          <div class="card-body p-0">
            <div v-if="store.loading" class="text-center py-4 text-muted">
              <span class="spinner-border spinner-border-sm me-2" role="status"></span>
              Loading…
            </div>
            <ul v-else-if="store.recentCustomers.length > 0" class="list-group list-group-flush">
              <li
                v-for="customer in store.recentCustomers"
                :key="customer.id"
                class="list-group-item d-flex align-items-center gap-3 py-3"
              >
                <div class="activity-avatar" style="background: #f0fdf4; color: #22c55e;">
                  <i class="bi bi-building-fill"></i>
                </div>
                <div class="min-w-0">
                  <p class="mb-0 fw-medium text-truncate">{{ customer.name }}</p>
                  <p class="mb-0 small text-muted text-truncate">{{ customer.email }}</p>
                </div>
              </li>
            </ul>
            <div v-else class="text-center py-4 text-muted small">
              No customers yet.
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="card h-100">
          <div class="card-header d-flex align-items-center gap-2">
            <i class="bi bi-person-lines-fill text-purple"></i>
            <span class="fw-medium">Recent Contacts</span>
          </div>
          <div class="card-body p-0">
            <div v-if="store.loading" class="text-center py-4 text-muted">
              <span class="spinner-border spinner-border-sm me-2" role="status"></span>
              Loading…
            </div>
            <ul v-else-if="store.recentContacts.length > 0" class="list-group list-group-flush">
              <li
                v-for="contact in store.recentContacts"
                :key="contact.id"
                class="list-group-item d-flex align-items-center gap-3 py-3"
              >
                <div class="activity-avatar" style="background: #fdf4ff; color: #a855f7;">
                  <i class="bi bi-person-fill"></i>
                </div>
                <div class="min-w-0">
                  <p class="mb-0 fw-medium text-truncate">{{ contact.name }}</p>
                  <p class="mb-0 small text-muted text-truncate">{{ contact.email ?? '—' }}</p>
                </div>
              </li>
            </ul>
            <div v-else class="text-center py-4 text-muted small">
              No contacts yet.
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.activity-avatar {
  width: 36px;
  height: 36px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 0.9rem;
  flex-shrink: 0;
}
.min-w-0 {
  min-width: 0;
}
.text-purple {
  color: #a855f7;
}
</style>
