<script setup>
import { Link } from '@inertiajs/vue3'

defineProps({
  links: {
    type: Array,
    required: true,
  },
})
</script>

<template>
  <div class="flex flex-wrap gap-1 mt-6">
    <template v-for="(link, key) in links" :key="key">
      <span
        v-if="link.url === null"
        class="px-3 py-2 text-sm text-gray-400 border rounded"
        v-html="link.label"
      />
      <Link
        v-else
        :href="link.url"
        class="px-3 py-2 text-sm border rounded hover:bg-gray-200"
        :class="{ 'bg-gray-900 text-white': link.active }"
        v-html="link.label"
      />
    </template>
  </div>
</template>
