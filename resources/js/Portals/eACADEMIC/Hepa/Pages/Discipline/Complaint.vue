<script setup lang="ts">
import HepaLayout from '../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Badge } from '@/Shared/Components/ui/badge';

const complaints = [
    { id: 'CMP-2024-001', complainant: 'Siti Aminah', against: 'Ahmad Faiz', date: '2024-10-12', status: 'New' as const },
    { id: 'CMP-2024-002', complainant: 'Rahman Ali', against: 'Nurul Huda', date: '2024-10-15', status: 'Reviewing' as const },
    { id: 'CMP-2024-003', complainant: 'Lee Wei Ming', against: 'Mohammad Aiman', date: '2024-10-18', status: 'Closed' as const },
    { id: 'CMP-2024-004', complainant: 'Fatimah Zahra', against: 'Haziq Idris', date: '2024-10-22', status: 'Reviewing' as const },
    { id: 'CMP-2024-005', complainant: 'Aisyah Putri', against: 'Unknown', date: '2024-10-25', status: 'New' as const },
    { id: 'CMP-2024-006', complainant: 'Tan Chee Keong', against: 'Siti Khadijah', date: '2024-10-28', status: 'Closed' as const },
];

const statusVariant = (status: string) => {
    if (status === 'New') return 'destructive' as const;
    if (status === 'Reviewing') return 'secondary' as const;
    return 'default' as const;
};
</script>

<template>
    <HepaLayout title="Complaints" eyebrow="Discipline">
        <AppDataCard title="Discipline Complaints" icon="scale" variant="section">
            <template #actions>
                <Badge variant="secondary" class="text-[10px]">{{ complaints.length }} Total</Badge>
            </template>
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b text-left">
                        <th class="pb-2 pt-1 font-medium text-muted-foreground">Complaint ID</th>
                        <th class="pb-2 pt-1 font-medium text-muted-foreground">Complainant</th>
                        <th class="pb-2 pt-1 font-medium text-muted-foreground">Against</th>
                        <th class="pb-2 pt-1 font-medium text-muted-foreground">Date</th>
                        <th class="pb-2 pt-1 font-medium text-muted-foreground text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="item in complaints" :key="item.id" class="border-b last:border-0">
                        <td class="py-2.5 font-medium">{{ item.id }}</td>
                        <td class="py-2.5">{{ item.complainant }}</td>
                        <td class="py-2.5 text-muted-foreground">{{ item.against }}</td>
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
