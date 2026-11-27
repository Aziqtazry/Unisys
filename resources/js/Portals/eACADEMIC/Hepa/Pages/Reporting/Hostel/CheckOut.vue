<script setup lang="ts">
import { CalendarX, Search } from '@lucide/vue';
import HepaLayout from '../../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';

const checkOutData = [
    { name: 'Chong Wei Ming', matricNo: '2022101107', block: 'Block D', room: 'D-215', checkOut: '15 Oct 2026', time: '02:30 PM' },
    { name: 'Razif bin Ismail', matricNo: '2022101108', block: 'Block D', room: 'D-102', checkOut: '10 Oct 2026', time: '11:00 AM' },
    { name: 'Lim Hui Fen', matricNo: '2022101109', block: 'Block A', room: 'A-318', checkOut: '05 Oct 2026', time: '09:45 AM' },
    { name: 'Siti Zubaidah binti Ali', matricNo: '2022101110', block: 'Block B', room: 'B-207', checkOut: '28 Sep 2026', time: '03:15 PM' },
    { name: 'Farhan bin Kamal', matricNo: '2022101111', block: 'Block C', room: 'C-115', checkOut: '20 Sep 2026', time: '01:00 PM' },
];
</script>

<template>
    <HepaLayout title="Check-Out Report" eyebrow="Reporting">
        <div class="mb-4 flex items-center justify-between">
            <div class="relative w-64 sm:w-80">
                <Search class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                <Input class="pl-9 h-9 bg-muted border-none placeholder:text-muted-foreground" placeholder="Search check-outs..." />
            </div>
            <Button size="sm" class="gap-2">
                <CalendarX class="size-4" /> Export Report
            </Button>
        </div>

        <AppDataCard title="Student Check-Out Records" icon="calendar-x" variant="section">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Student Name</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Matric No</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Block</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Room</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Check-Out Date</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="r in checkOutData" :key="r.matricNo" class="border-b last:border-0 group">
                            <td class="py-3 font-medium">{{ r.name }}</td>
                            <td class="py-3 font-mono text-xs">{{ r.matricNo }}</td>
                            <td class="py-3 text-muted-foreground">{{ r.block }}</td>
                            <td class="py-3 font-mono text-xs">{{ r.room }}</td>
                            <td class="py-3 text-muted-foreground">{{ r.checkOut }}</td>
                            <td class="py-3">{{ r.time }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppDataCard>
    </HepaLayout>
</template>
