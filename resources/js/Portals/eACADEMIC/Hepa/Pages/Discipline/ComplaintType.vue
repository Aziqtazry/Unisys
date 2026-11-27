<script setup lang="ts">
import HepaLayout from '../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';

const complaintTypes = [
    { name: 'Harassment', category: 'Behavioral', description: 'Verbal, physical, or psychological harassment' },
    { name: 'Theft', category: 'Criminal', description: 'Theft of personal or university property' },
    { name: 'Noise Complaint', category: 'Residential', description: 'Excessive noise in hostel areas' },
    { name: 'Bullying', category: 'Behavioral', description: 'Repeated aggressive behavior towards another student' },
    { name: 'Substance Abuse', category: 'Health', description: 'Use or possession of prohibited substances' },
];
</script>

<template>
    <HepaLayout title="Complaint Types" eyebrow="Discipline">
        <AppDataCard title="Complaint Types" icon="scale" variant="section">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b text-left">
                        <th class="pb-2 pt-1 font-medium text-muted-foreground">Type Name</th>
                        <th class="pb-2 pt-1 font-medium text-muted-foreground">Category</th>
                        <th class="pb-2 pt-1 font-medium text-muted-foreground">Description</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="item in complaintTypes" :key="item.name" class="border-b last:border-0">
                        <td class="py-2.5 font-medium">{{ item.name }}</td>
                        <td class="py-2.5 text-muted-foreground">{{ item.category }}</td>
                        <td class="py-2.5 text-muted-foreground">{{ item.description }}</td>
                    </tr>
                </tbody>
            </table>
        </AppDataCard>
    </HepaLayout>
</template>
