<script setup>
import { computed } from 'vue'

const props = defineProps({
  status: {
    type: String,
    required: true
  }
})

const styles = {
  'feldolgozás alatt': {
    label: 'Feldolgozás alatt',
    badge: 'bg-origin-ethiopia/15 text-foreground',
    dot: 'bg-origin-ethiopia'
  },
  'szállítás alatt': {
    label: 'Szállítás alatt',
    badge: 'bg-origin-colombia/15 text-foreground',
    dot: 'bg-origin-colombia'
  },
  'kézbesítve': {
    label: 'Kézbesítve',
    badge: 'bg-tea/15 text-tea',
    dot: 'bg-tea'
  },
  'lemondva': {
    label: 'Lemondva',
    badge: 'bg-destructive/15 text-destructive',
    dot: 'bg-destructive'
  }
}

const current = computed(
  () =>
    styles[props.status] ?? {
      label: props.status,
      badge: 'bg-secondary text-foreground',
      dot: 'bg-muted-foreground'
    }
)
</script>

<template>
  <span
    class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold whitespace-nowrap"
    :class="current.badge"
  >
    <span class="size-1.5 rounded-full" :class="current.dot" aria-hidden="true" />
    {{ current.label }}
  </span>
</template>
