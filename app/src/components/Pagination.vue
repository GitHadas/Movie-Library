<template>
  <div class="pagination">
    <button @click="prev" :disabled="currentPage <= 1">Prev</button>
    <span>{{ currentPage }} / {{ totalPages }}</span>
    <button @click="next" :disabled="currentPage >= totalPages">Next</button>
  </div>
</template>

<script setup>
import { computed, defineProps, defineEmits } from 'vue'

const props = defineProps({
  currentPage: Number,
  totalPages: Number
})

const emit = defineEmits(['update:currentPage'])

const prev = () => {
  if (props.currentPage > 1) emit('update:currentPage', props.currentPage - 1)
}
const next = () => {
  if (props.currentPage < props.totalPages) emit('update:currentPage', props.currentPage + 1)
}
</script>

<style>
.pagination {
  margin-top: 1rem;
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 1rem;
}
button:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}
</style>