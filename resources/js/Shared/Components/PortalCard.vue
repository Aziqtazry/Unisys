<script setup lang="ts">
defineProps<{
    title: string;
    description: string;
    href: string;
}>();
</script>

<template>
    <a
        :href="href"
        class="block rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:border-blue-300 hover:shadow-md"
    >
        <h2 class="text-lg font-semibold text-slate-950">{{ title }}</h2>
        <p class="mt-2 text-sm leading-6 text-slate-600">{{ description }}</p>
    </a>
</template>
