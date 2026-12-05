<script setup>
import { computed } from 'vue';
import BaseBadge from './BaseBadge.vue';

const props = defineProps({
  status: {
    type: String,
    required: true,
  },
});

const normalized = computed(() => props.status.toLowerCase());

const tone = computed(() => {
  if (
    ['approved', 'delivered', 'paid', 'active', 'completed', 'resolved', 'published'].includes(
      normalized.value,
    )
  ) {
    return 'success';
  }
  if (['pending', 'processing', 'requested', 'in_progress', 'draft', 'open'].includes(normalized.value)) {
    return 'warning';
  }
  if (
    ['rejected', 'cancelled', 'suspended', 'failed', 'blocked', 'inactive', 'unpublished'].includes(
      normalized.value,
    )
  ) {
    return 'danger';
  }
  if (['shipped', 'confirmed', 'accepted', 'refunded'].includes(normalized.value)) {
    return 'accent';
  }
  return 'neutral';
});

const label = computed(() =>
  props.status
    .replace(/_/g, ' ')
    .replace(/\b\w/g, (char) => char.toUpperCase()),
);
</script>

<template>
  <BaseBadge :tone="tone">{{ label }}</BaseBadge>
</template>
