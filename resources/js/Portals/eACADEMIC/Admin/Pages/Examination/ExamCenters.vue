<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import { AppDataCard } from '@/Shared/Components';
</script>

<template>
    <Head title="ExamCenters" />
    <AdminLayout title="ExamCenters">
        <AppDataCard title="ExamCenters" icon="settings" variant="section">
            <div class="flex flex-col items-center justify-center py-16 text-center">
                <p class="text-sm text-muted-foreground">This is a placeholder page for the ExamCenters module.</p>
            </div>
        </AppDataCard>
    </AdminLayout>
</template>
