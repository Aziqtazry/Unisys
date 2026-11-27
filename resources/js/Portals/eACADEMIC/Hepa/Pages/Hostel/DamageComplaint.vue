<script setup lang="ts">
import { Wrench } from '@lucide/vue';
import HepaLayout from '../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Badge } from '@/Shared/Components/ui/badge';

const damageComplaints = [
    { id: 'DC-2024-0101', student: 'Ahmad bin Zulkefli', block: 'Block A', room: 'A-205', damageType: 'Broken Window', reportedDate: '10 Jan 2024', status: 'In Progress' },
    { id: 'DC-2024-0102', student: 'Siti Aminah binti Karim', block: 'Block B', room: 'B-112', damageType: 'Leaking Faucet', reportedDate: '14 Jan 2024', status: 'Pending' },
    { id: 'DC-2024-0103', student: 'Lee Wei Ming', block: 'Block C', room: 'C-308', damageType: 'Electrical Fault', reportedDate: '20 Jan 2024', status: 'Resolved' },
    { id: 'DC-2024-0104', student: 'Muhammad Irfan bin Hassan', block: 'Block A', room: 'A-118', damageType: 'Damaged Furniture', reportedDate: '01 Feb 2024', status: 'In Progress' },
    { id: 'DC-2024-0105', student: 'Fatimah binti Omar', block: 'Block D', room: 'D-210', damageType: 'Clogged Drainage', reportedDate: '05 Feb 2024', status: 'Pending' },
    { id: 'DC-2024-0106', student: 'Nurul Izzah binti Rahim', block: 'Block B', room: 'B-204', damageType: 'Broken Window', reportedDate: '12 Feb 2024', status: 'Resolved' },
];

function statusVariants(status: string): string {
    const map: Record<string, string> = {
        Pending: 'bg-slate-500 text-white',
        'In Progress': 'bg-amber-500 text-white',
        Resolved: 'bg-emerald-500 text-white',
    };
    return map[status] || 'bg-slate-300';
}
</script>

<template>
    <HepaLayout title="Damage Complaints" eyebrow="Hostel">
        <AppDataCard title="Damage Complaint Records" icon="file" variant="section" class="w-full">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b text-left">
                            <th class="pb-3 pt-1 font-medium text-muted-foreground w-1/6">Complaint ID</th>
                            <th class="pb-3 pt-1 font-medium text-muted-foreground">Student</th>
                            <th class="pb-3 pt-1 font-medium text-muted-foreground w-28">Block</th>
                            <th class="pb-3 pt-1 font-medium text-muted-foreground w-24 text-center">Room</th>
                            <th class="pb-3 pt-1 font-medium text-muted-foreground">Damage Type</th>
                            <th class="pb-3 pt-1 font-medium text-muted-foreground w-36 text-center">Reported Date</th>
                            <th class="pb-3 pt-1 font-medium text-muted-foreground w-32 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="item in damageComplaints" :key="item.id" class="border-b last:border-0">
                            <td class="py-3 font-mono text-xs">{{ item.id }}</td>
                            <td class="py-3 font-medium">{{ item.student }}</td>
                            <td class="py-3">{{ item.block }}</td>
                            <td class="py-3 text-center">{{ item.room }}</td>
                            <td class="py-3 text-muted-foreground">{{ item.damageType }}</td>
                            <td class="py-3 text-center text-muted-foreground">{{ item.reportedDate }}</td>
                            <td class="py-3 text-center">
                                <Badge :class="statusVariants(item.status)">{{ item.status }}</Badge>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppDataCard>
    </HepaLayout>
</template>
