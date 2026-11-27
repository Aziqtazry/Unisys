<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AdminLayout from '../../../Layouts/AdminLayout.vue';
import { AppDataCard } from '@/Shared/Components';
</script>

<template>
    <Head title="CourseList" />
    <AdminLayout title="CourseList">
        <AppDataCard title="CourseList" icon="settings" variant="section">
            <div class="flex flex-col items-center justify-center py-16 text-center">
                <p class="text-sm text-muted-foreground">This is a placeholder page for the CourseList module.</p>
            </div>
        </AppDataCard>
    </AdminLayout>
</template>
