<script setup lang="ts">
import { Card, CardContent } from '@/Shared/Components/ui/card';
import { Badge } from '@/Shared/Components/ui/badge';

defineProps<{
    title: string;
    description: string;
    href: string;
    status?: string;
}>();
</script>

<template>
    <a
        :href="href"
        class="group block transition hover:-translate-y-0.5"
    >
        <Card class="h-full transition group-hover:border-primary/30 group-hover:shadow-md">
            <CardContent class="p-5">
                <div class="flex items-start justify-between gap-4">
                    <h3 class="font-semibold text-card-foreground group-hover:text-primary">{{ title }}</h3>
                    <Badge variant="muted">{{ status ?? 'Planned' }}</Badge>
                </div>
                <p class="mt-2 text-sm leading-6 text-muted-foreground">{{ description }}</p>
            </CardContent>
        </Card>
    </a>
</template>
