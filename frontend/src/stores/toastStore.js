import { defineStore } from 'pinia'
import { ref } from 'vue'

export const useToastStore = defineStore('toast', () => {
  const toasts = ref([])
  let nextId = 0

  function add(type, message, duration = 4000) {
    const id = ++nextId
    toasts.value.push({ id, type, message })
    setTimeout(() => remove(id), duration)
  }

  function success(message) {
    add('success', message)
  }

  function error(message) {
    add('error', message)
  }

  function remove(id) {
    toasts.value = toasts.value.filter(t => t.id !== id)
  }

  return { toasts, success, error, remove }
})
