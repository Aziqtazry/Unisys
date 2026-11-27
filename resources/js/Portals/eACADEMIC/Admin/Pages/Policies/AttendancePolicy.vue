<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AdminLayout from '../../Layouts/AdminLayout.vue';
import { AppDataCard } from '@/Shared/Components';
</script>

<template>
    <Head title="AttendancePolicy" />
    <AdminLayout title="AttendancePolicy">
        <AppDataCard title="AttendancePolicy" icon="settings" variant="section">
            <div class="flex flex-col items-center justify-center py-16 text-center">
                <p class="text-sm text-muted-foreground">This is a placeholder page for the AttendancePolicy module.</p>
            </div>
        </AppDataCard>
    </AdminLayout>
</template>
