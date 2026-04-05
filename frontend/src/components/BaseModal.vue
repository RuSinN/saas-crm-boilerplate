<script setup>
defineProps({
  show:  { type: Boolean, required: true },
  title: { type: String,  required: true },
  size:  { type: String,  default: '' }, // '', 'sm', 'lg', 'xl'
})
defineEmits(['close'])
</script>

<template>
  <Teleport to="body">
    <template v-if="show">
      <div class="modal-backdrop fade show"></div>
      <div
        class="modal fade show d-block"
        tabindex="-1"
        role="dialog"
        @click.self="$emit('close')"
      >
        <div
          class="modal-dialog modal-dialog-centered"
          :class="size ? `modal-${size}` : ''"
        >
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">{{ title }}</h5>
              <button type="button" class="btn-close" @click="$emit('close')" />
            </div>
            <slot />
          </div>
        </div>
      </div>
    </template>
  </Teleport>
</template>
