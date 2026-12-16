<script setup>
const props = defineProps({
  modelValue: {
    type: String,
    required: true
  },
  disabled: {
    type: Boolean,
    default: false
  }
})

const emit = defineEmits(['change'])

const statuses = [
  { value: 'feldolgozás alatt', label: 'Feldolgozás alatt' },
  { value: 'szállítás alatt', label: 'Szállítás alatt' },
  { value: 'kézbesítve', label: 'Kézbesítve' },
  { value: 'lemondva', label: 'Lemondva' }
]

function onChange(event) {
  const nextValue = event.target.value
  event.target.value = props.modelValue
  emit('change', nextValue)
}
</script>

<template>
  <select
    :value="modelValue"
    :disabled="disabled"
    aria-label="Rendelés állapota"
    class="cursor-pointer rounded-lg border border-border bg-card px-3 py-1.5 text-sm font-medium outline-none focus-visible:border-ring focus-visible:ring-2 focus-visible:ring-ring/30 disabled:cursor-not-allowed disabled:opacity-50"
    @change="onChange"
  >
    <option v-for="s of statuses" :key="s.value" :value="s.value">
      {{ s.label }}
    </option>
  </select>
</template>
