<script setup lang="ts">
import type { HTMLAttributes } from 'vue';
import { Card } from '@/Shared/Components/ui/card';

defineProps<{ class?: HTMLAttributes['class'] }>();
</script>

<template>
    <Card :class="class">
        <slot />
    </Card>
</template>
