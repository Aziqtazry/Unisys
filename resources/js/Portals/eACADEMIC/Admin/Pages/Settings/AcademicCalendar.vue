<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import { AppDataCard } from '@/Shared/Components';
</script>

<template>
    <Head title="Academic Calendar" />
    <AdminLayout title="Academic Calendar">
        <AppDataCard title="Academic Calendar" icon="settings" variant="section">
            <div class="flex flex-col items-center justify-center py-16 text-center">
                <p class="text-sm text-muted-foreground">Manage the university-wide academic calendar, important dates, and holidays.</p>
            </div>
        </AppDataCard>
    </AdminLayout>
</template>
