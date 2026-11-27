<script setup lang="ts">
import AppStatusBadge from '@/Shared/Components/AppStatusBadge.vue';

defineProps<{ tone?: 'green' | 'yellow' | 'red' | 'blue' | 'gray' }>();
</script>

<template>
    <AppStatusBadge :tone="tone">
        <slot />
    </AppStatusBadge>
</template>
