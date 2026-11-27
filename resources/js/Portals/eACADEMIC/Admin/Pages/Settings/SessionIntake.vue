<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import { AppDataCard } from '@/Shared/Components';
</script>

<template>
    <Head title="Session Intake" />
    <AdminLayout title="Session Intake">
        <AppDataCard title="Session Intake" icon="settings" variant="section">
            <div class="flex flex-col items-center justify-center py-16 text-center">
                <p class="text-sm text-muted-foreground">Manage academic sessions, intakes, and application periods.</p>
            </div>
        </AppDataCard>
    </AdminLayout>
</template>
