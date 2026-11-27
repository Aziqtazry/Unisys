<script setup lang="ts">
import { UserPlus } from '@lucide/vue';
import HepaLayout from '../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Badge } from '@/Shared/Components/ui/badge';

const registrationFields = [
    { label: 'Student Name', value: 'Ahmad bin Zulkebli' },
    { label: 'Matric No', value: '001234' },
    { label: 'Programme', value: 'BSc Computer Science' },
    { label: 'Block Assignment', value: 'Block A' },
    { label: 'Room No', value: 'A-205' },
    { label: 'Check-in Date', value: '01 Sep 2024' },
    { label: 'Status', value: 'Confirmed' },
];

const students = [
    { name: 'Sarah binti Anwar', matric: '002100', programme: 'BBA', block: 'Block B', room: 'B-112', date: '01 Sep 2024', status: 'Confirmed' as const },
    { name: 'Razif bin Ibrahim', matric: '002845', programme: 'BEng Civil', block: 'Block A', room: 'A-308', date: '02 Sep 2024', status: 'Pending' as const },
    { name: 'Chan Wei Jie', matric: '003199', programme: 'BSc IT', block: 'Block C', room: 'C-104', date: '02 Sep 2024', status: 'Confirmed' as const },
    { name: 'Aisyah binti Hassan', matric: '003456', programme: 'BA English', block: 'Block D', room: 'D-210', date: '03 Sep 2024', status: 'Rejected' as const },
];

const statusVariant = (status: string) => {
    if (status === 'Confirmed') return 'default' as const;
    if (status === 'Pending') return 'secondary' as const;
    return 'destructive' as const;
};
</script>

<template>
    <HepaLayout title="New Student Registration" eyebrow="Hostel">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <AppDataCard title="New Registration" icon="user" variant="section" class="lg:col-span-1 h-fit">
                <div class="space-y-4">
                    <div v-for="field in registrationFields" :key="field.label">
                        <p class="text-xs font-medium text-muted-foreground uppercase tracking-wider mb-1">{{ field.label }}</p>
                        <p v-if="field.label !== 'Status'" class="text-sm font-semibold text-foreground">{{ field.value }}</p>
                        <Badge v-else :variant="statusVariant(field.value)" class="text-[10px]">{{ field.value }}</Badge>
                    </div>
                </div>
            </AppDataCard>

            <AppDataCard title="Registered Students" icon="users" variant="section" class="lg:col-span-2">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b text-left">
                            <th class="pb-2 pt-1 font-medium text-muted-foreground">Student Name</th>
                            <th class="pb-2 pt-1 font-medium text-muted-foreground">Matric No</th>
                            <th class="pb-2 pt-1 font-medium text-muted-foreground">Programme</th>
                            <th class="pb-2 pt-1 font-medium text-muted-foreground">Block</th>
                            <th class="pb-2 pt-1 font-medium text-muted-foreground text-center">Room</th>
                            <th class="pb-2 pt-1 font-medium text-muted-foreground">Check-in Date</th>
                            <th class="pb-2 pt-1 font-medium text-muted-foreground text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="s in students" :key="s.matric" class="border-b last:border-0">
                            <td class="py-2.5 font-medium">{{ s.name }}</td>
                            <td class="py-2.5 text-muted-foreground">{{ s.matric }}</td>
                            <td class="py-2.5 text-muted-foreground">{{ s.programme }}</td>
                            <td class="py-2.5 text-muted-foreground">{{ s.block }}</td>
                            <td class="py-2.5 text-center">{{ s.room }}</td>
                            <td class="py-2.5 text-muted-foreground">{{ s.date }}</td>
                            <td class="py-2.5 text-center">
                                <Badge :variant="statusVariant(s.status)" class="text-[10px]">{{ s.status }}</Badge>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </AppDataCard>
        </div>
    </HepaLayout>
</template>
