<script setup lang="ts">
import { Card, CardContent } from '@/Shared/Components/ui/card';

defineProps<{
    label: string;
    value: string;
    helper?: string;
    tone?: 'blue' | 'emerald' | 'amber' | 'rose' | 'slate';
}>();

const toneClasses = {
    blue: 'bg-blue-600',
    emerald: 'bg-emerald-600',
    amber: 'bg-amber-500',
    rose: 'bg-rose-600',
    slate: 'bg-slate-600',
};
</script>

<template>
    <Card>
        <CardContent class="p-5">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="text-sm font-medium text-muted-foreground">{{ label }}</p>
                <p class="mt-2 text-3xl font-bold tracking-tight text-card-foreground">{{ value }}</p>
            </div>
            <span :class="['mt-1 h-3 w-3 rounded-full', toneClasses[tone ?? 'blue']]" />
        </div>
        <p v-if="helper" class="mt-3 text-sm text-muted-foreground">{{ helper }}</p>
        </CardContent>
    </Card>
</template>
