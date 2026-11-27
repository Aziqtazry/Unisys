<script setup lang="ts">
import HepaLayout from '../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Badge } from '@/Shared/Components/ui/badge';
import { Scale } from '@lucide/vue';

const disciplineTypes = [
    { name: 'Cheating in Examination', description: 'Any form of academic dishonesty during exams', severity: 'Major' as const },
    { name: 'Plagiarism', description: 'Submitting others\' work as own without attribution', severity: 'Major' as const },
    { name: 'Vandalism', description: 'Damaging or defacing university property', severity: 'Major' as const },
    { name: 'Late Attendance', description: 'Habitual late arrival to classes', severity: 'Minor' as const },
    { name: 'Improper Attire', description: 'Not adhering to university dress code', severity: 'Minor' as const },
];
</script>

<template>
    <HepaLayout title="Discipline Type" eyebrow="Discipline">
        <AppDataCard title="Discipline Types" icon="scale" variant="section">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b text-left">
                        <th class="pb-2 pt-1 font-medium text-muted-foreground">Type Name</th>
                        <th class="pb-2 pt-1 font-medium text-muted-foreground">Description</th>
                        <th class="pb-2 pt-1 font-medium text-muted-foreground text-center">Severity</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="item in disciplineTypes" :key="item.name" class="border-b last:border-0">
                        <td class="py-2.5 font-medium">{{ item.name }}</td>
                        <td class="py-2.5 text-muted-foreground">{{ item.description }}</td>
                        <td class="py-2.5 text-center">
                            <Badge :variant="item.severity === 'Major' ? 'destructive' : 'secondary'" class="text-[10px]">{{ item.severity }}</Badge>
                        </td>
                    </tr>
                </tbody>
            </table>
        </AppDataCard>
    </HepaLayout>
</template>
