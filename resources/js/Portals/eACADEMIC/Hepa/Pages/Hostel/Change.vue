<script setup lang="ts">
import { ArrowRightLeft } from '@lucide/vue';
import HepaLayout from '../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Badge } from '@/Shared/Components/ui/badge';

const changeRequests = [
    { name: 'Ahmad bin Zulkefli', matric: '001254', from: 'A-205', to: 'A-210', reason: 'Roommate conflict', status: 'Pending' },
    { name: 'Siti Aminah binti Karim', matric: '002387', from: 'B-112', to: 'D-108', reason: 'Closer to lecture hall', status: 'Approved' },
    { name: 'Lee Wei Ming', matric: '001567', from: 'C-308', to: 'C-104', reason: 'Study environment', status: 'Rejected' },
    { name: 'Muhammad Irfan bin Hassan', matric: '001890', from: 'A-118', to: 'B-204', reason: 'Medical requirement', status: 'Pending' },
    { name: 'Nurul Izzah binti Rahim', matric: '001456', from: 'D-210', to: 'A-105', reason: 'Group project proximity', status: 'Approved' },
];

function statusVariants(status: string): string {
    const map: Record<string, string> = {
        Pending: 'bg-amber-500 text-white',
        Approved: 'bg-emerald-500 text-white',
        Rejected: 'bg-rose-500 text-white',
    };
    return map[status] || 'bg-slate-300';
}
</script>

<template>
    <HepaLayout title="Room Change Requests" eyebrow="Hostel">
        <AppDataCard title="Room Change Requests" icon="activity" variant="section" class="w-full">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b text-left">
                            <th class="pb-3 pt-1 font-medium text-muted-foreground">Student Name</th>
                            <th class="pb-3 pt-1 font-medium text-muted-foreground w-28">Matric No</th>
                            <th class="pb-3 pt-1 font-medium text-muted-foreground w-28">From</th>
                            <th class="pb-3 pt-1 font-medium text-muted-foreground w-28">To</th>
                            <th class="pb-3 pt-1 font-medium text-muted-foreground">Reason</th>
                            <th class="pb-3 pt-1 font-medium text-muted-foreground w-28 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="req in changeRequests" :key="req.matric" class="border-b last:border-0">
                            <td class="py-3 font-medium">{{ req.name }}</td>
                            <td class="py-3 font-mono text-xs">{{ req.matric }}</td>
                            <td class="py-3 text-muted-foreground">{{ req.from }}</td>
                            <td class="py-3">{{ req.to }}</td>
                            <td class="py-3 text-muted-foreground">{{ req.reason }}</td>
                            <td class="py-3 text-center">
                                <Badge :class="statusVariants(req.status)">{{ req.status }}</Badge>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppDataCard>
    </HepaLayout>
</template>
