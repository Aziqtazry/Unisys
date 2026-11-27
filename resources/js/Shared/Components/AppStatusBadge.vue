<script setup lang="ts">
import { Badge } from '@/Shared/Components/ui/badge';

defineProps<{
    tone?: 'green' | 'yellow' | 'red' | 'blue' | 'gray';
}>();

const variants = {
    green: 'success',
    yellow: 'warning',
    red: 'destructive',
    blue: 'info',
    gray: 'muted',
} as const;
</script>

<template>
    <Badge :variant="variants[tone ?? 'gray']">
        <slot />
    </Badge>
</template>
