<script setup lang="ts">
import type { HTMLAttributes } from "vue"
import { cn } from '@/Shared/lib/utils'

const props = defineProps<{
  class?: HTMLAttributes["class"]
}>()
</script>

<template>
  <div :class="cn('flex flex-col gap-y-1.5 border-b bg-muted/5 px-6 pt-2.5 pb-2.5', props.class)">
    <slot />
  </div>
</template>
