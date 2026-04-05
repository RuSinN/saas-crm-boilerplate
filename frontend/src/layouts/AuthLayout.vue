<script setup>
import Sidebar         from '@/components/Sidebar.vue'
import Topbar          from '@/components/Topbar.vue'
import ToastContainer  from '@/components/ToastContainer.vue'
</script>

<template>
  <div class="d-flex" style="min-height: 100vh;">
    <Sidebar />
    <div class="d-flex flex-column flex-grow-1" style="min-width: 0;">
      <Topbar />
      <main class="crm-main flex-grow-1 p-4">
        <RouterView />
      </main>
    </div>
  </div>
  <ToastContainer />
</template>
