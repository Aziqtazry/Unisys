<script setup lang="ts">
import HepaLayout from '../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Badge } from '@/Shared/Components/ui/badge';

const cases = [
    { id: 'DCM-2024-001', student: 'Ahmad Faiz Rahman', type: 'Cheating in Examination', date: '2024-10-15', status: 'Pending' as const },
    { id: 'DCM-2024-002', student: 'Nurul Aisyah', type: 'Plagiarism', date: '2024-10-18', status: 'Investigating' as const },
    { id: 'DCM-2024-003', student: 'Muhammad Haziq', type: 'Vandalism', date: '2024-10-20', status: 'Resolved' as const },
    { id: 'DCM-2024-004', student: 'Siti Khadijah', type: 'Late Attendance', date: '2024-10-22', status: 'Pending' as const },
    { id: 'DCM-2024-005', student: 'Mohammad Aiman', type: 'Improper Attire', date: '2024-10-25', status: 'Resolved' as const },
    { id: 'DCM-2024-006', student: 'Fatimah Zahra', type: 'Plagiarism', date: '2024-10-28', status: 'Investigating' as const },
];

const statusVariant = (status: string) => {
    if (status === 'Pending') return 'destructive' as const;
    if (status === 'Investigating') return 'secondary' as const;
    return 'default' as const;
};
</script>

<template>
    <HepaLayout title="Discipline Details" eyebrow="Discipline">
        <AppDataCard title="Discipline Case Details" icon="scale" variant="section">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b text-left">
                        <th class="pb-2 pt-1 font-medium text-muted-foreground">Case ID</th>
                        <th class="pb-2 pt-1 font-medium text-muted-foreground">Student Name</th>
                        <th class="pb-2 pt-1 font-medium text-muted-foreground">Type</th>
                        <th class="pb-2 pt-1 font-medium text-muted-foreground">Date Filed</th>
                        <th class="pb-2 pt-1 font-medium text-muted-foreground text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="item in cases" :key="item.id" class="border-b last:border-0">
                        <td class="py-2.5 font-medium">{{ item.id }}</td>
                        <td class="py-2.5">{{ item.student }}</td>
                        <td class="py-2.5 text-muted-foreground">{{ item.type }}</td>
                        <td class="py-2.5 text-muted-foreground">{{ item.date }}</td>
                        <td class="py-2.5 text-center">
                            <Badge :variant="statusVariant(item.status)" class="text-[10px]">{{ item.status }}</Badge>
                        </td>
                    </tr>
                </tbody>
            </table>
        </AppDataCard>
    </HepaLayout>
</template>
