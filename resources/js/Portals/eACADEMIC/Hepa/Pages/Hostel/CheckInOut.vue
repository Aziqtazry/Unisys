<script setup lang="ts">
import { LogIn, LogOut } from '@lucide/vue';
import HepaLayout from '../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Badge } from '@/Shared/Components/ui/badge';

const checkInOutLogs = [
    { name: 'Ahmad bin Zulkefli', matric: '001254', block: 'Block A', room: 'A-205', type: 'Check-In', date: '01 Sep 2024' },
    { name: 'Siti Aminah binti Karim', matric: '002387', block: 'Block B', room: 'B-112', type: 'Check-In', date: '01 Sep 2024' },
    { name: 'Lee Wei Ming', matric: '001567', block: 'Block C', room: 'C-308', type: 'Check-Out', date: '02 Sep 2024' },
    { name: 'Muhammad Irfan bin Hassan', matric: '001890', block: 'Block A', room: 'A-118', type: 'Check-In', date: '03 Sep 2024' },
    { name: 'Fatimah binti Omar', matric: '002100', block: 'Block D', room: 'D-210', type: 'Check-Out', date: '04 Sep 2024' },
    { name: 'Nurul Izzah binti Rahim', matric: '001456', block: 'Block B', room: 'B-204', type: 'Check-In', date: '05 Sep 2024' },
    { name: 'Razif bin Ibrahim', matric: '002845', block: 'Block C', room: 'C-104', type: 'Check-In', date: '05 Sep 2024' },
    { name: 'Tan Mei Ling', matric: '003001', block: 'Block A', room: 'A-308', type: 'Check-Out', date: '06 Sep 2024' },
];

function typeVariants(type: string): string {
    return type === 'Check-In'
        ? 'bg-emerald-500 text-white'
        : 'bg-rose-500 text-white';
}
</script>

<template>
    <HepaLayout title="Check In / Check Out" eyebrow="Hostel">
        <AppDataCard title="Check In / Check Out Logs" icon="activity" variant="section" class="w-full">
            <!-- Actions slot not used, content directly in slot -->
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b text-left">
                            <th class="pb-3 pt-1 font-medium text-muted-foreground">Student Name</th>
                            <th class="pb-3 pt-1 font-medium text-muted-foreground w-28">Matric No</th>
                            <th class="pb-3 pt-1 font-medium text-muted-foreground w-28">Block</th>
                            <th class="pb-3 pt-1 font-medium text-muted-foreground w-24 text-center">Room</th>
                            <th class="pb-3 pt-1 font-medium text-muted-foreground w-28 text-center">Type</th>
                            <th class="pb-3 pt-1 font-medium text-muted-foreground w-36 text-center">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="log in checkInOutLogs" :key="log.matric + log.date" class="border-b last:border-0">
                            <td class="py-3 font-medium">{{ log.name }}</td>
                            <td class="py-3 font-mono text-xs">{{ log.matric }}</td>
                            <td class="py-3">{{ log.block }}</td>
                            <td class="py-3 text-center">{{ log.room }}</td>
                            <td class="py-3 text-center">
                                <Badge :class="typeVariants(log.type)">
                                    <component :is="log.type === 'Check-In' ? LogIn : LogOut" class="size-3 mr-1" />
                                    {{ log.type }}
                                </Badge>
                            </td>
                            <td class="py-3 text-center text-muted-foreground">{{ log.date }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppDataCard>
    </HepaLayout>
</template>
