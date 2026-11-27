<script setup lang="ts">
import { Button } from '@/Shared/Components/ui/button';
import { computed } from 'vue';

const props = defineProps<{
    eyebrow?: string;
    title: string;
    description?: string;
    primaryAction?: string;
    primaryActionHref?: string;
}>();

const emit = defineEmits<{
    (e: 'primary-action'): void;
}>();

const showPrimary = computed(() => !!props.primaryAction);

function onPrimaryClick(event: MouseEvent) {
    if (!props.primaryActionHref) {
        event.preventDefault();
        emit('primary-action');
    }
}
</script>

<template>
    <div class="mb-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p v-if="eyebrow" class="text-xs font-bold uppercase tracking-widest text-blue-600">{{ eyebrow }}</p>
                <h1 class="text-2xl font-bold tracking-tight text-slate-950">{{ title }}</h1>
            </div>
            <Button v-if="showPrimary" as="a" :href="primaryActionHref ?? '#'" class="shrink-0" @click="onPrimaryClick">
                {{ primaryAction }}
            </Button>
        </div>
    </div>
</template>
