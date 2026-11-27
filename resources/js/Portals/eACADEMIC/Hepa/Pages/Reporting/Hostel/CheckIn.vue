<script setup lang="ts">
import { CalendarCheck, Search } from '@lucide/vue';
import HepaLayout from '../../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';

const checkInData = [
    { name: 'Nurul Aisyah Binti Hassan', matricNo: '2022101101', block: 'Block A', room: 'A-201', checkIn: '01 Aug 2026', time: '10:30 AM' },
    { name: 'Muhammad Irfan bin Ali', matricNo: '2022101102', block: 'Block A', room: 'A-205', checkIn: '01 Aug 2026', time: '11:15 AM' },
    { name: 'Sarah Lim Wei Ling', matricNo: '2022101103', block: 'Block B', room: 'B-103', checkIn: '02 Aug 2026', time: '09:00 AM' },
    { name: 'Aminah binti Rahman', matricNo: '2022101104', block: 'Block B', room: 'B-112', checkIn: '02 Aug 2026', time: '10:45 AM' },
    { name: 'Ahmad Zaki bin Yusof', matricNo: '2022101105', block: 'Block C', room: 'C-304', checkIn: '03 Aug 2026', time: '02:20 PM' },
    { name: 'Fatimah Zohra Abdullah', matricNo: '2022101106', block: 'Block C', room: 'C-108', checkIn: '01 Aug 2026', time: '03:10 PM' },
];
</script>

<template>
    <HepaLayout title="Check-In Report" eyebrow="Reporting">
        <div class="mb-4 flex items-center justify-between">
            <div class="relative w-64 sm:w-80">
                <Search class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                <Input class="pl-9 h-9 bg-muted border-none placeholder:text-muted-foreground" placeholder="Search check-ins..." />
            </div>
            <Button size="sm" class="gap-2">
                <CalendarCheck class="size-4" /> Export Report
            </Button>
        </div>

        <AppDataCard title="Student Check-In Records" icon="calendar-check" variant="section">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Student Name</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Matric No</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Block</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Room</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Check-In Date</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="r in checkInData" :key="r.matricNo" class="border-b last:border-0 group">
                            <td class="py-3 font-medium">{{ r.name }}</td>
                            <td class="py-3 font-mono text-xs">{{ r.matricNo }}</td>
                            <td class="py-3 text-muted-foreground">{{ r.block }}</td>
                            <td class="py-3 font-mono text-xs">{{ r.room }}</td>
                            <td class="py-3 text-muted-foreground">{{ r.checkIn }}</td>
                            <td class="py-3">{{ r.time }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppDataCard>
    </HepaLayout>
</template>
