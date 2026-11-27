<script setup lang="ts">
import { Home, Search } from '@lucide/vue';
import HepaLayout from '../../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Badge } from '@/Shared/Components/ui/badge';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';

const details = [
    { block: 'Block A', room: 'A-201', student: 'Nurul Aisyah Binti Hassan', matricNo: '2022101101', checkIn: '01 Aug 2026', status: 'Active' },
    { block: 'Block A', room: 'A-205', student: 'Muhammad Irfan bin Ali', matricNo: '2022101102', checkIn: '01 Aug 2026', status: 'Active' },
    { block: 'Block B', room: 'B-103', student: 'Sarah Lim Wei Ling', matricNo: '2022101103', checkIn: '02 Aug 2026', status: 'Active' },
    { block: 'Block B', room: 'B-112', student: 'Aminah binti Rahman', matricNo: '2022101104', checkIn: '02 Aug 2026', status: 'Active' },
    { block: 'Block C', room: 'C-304', student: 'Ahmad Zaki bin Yusof', matricNo: '2022101105', checkIn: '03 Aug 2026', status: 'Active' },
    { block: 'Block C', room: 'C-108', student: 'Fatimah Zohra Abdullah', matricNo: '2022101106', checkIn: '01 Aug 2026', status: 'Maintenance' },
];

const statusVariant = (s: string) => s === 'Active' ? 'success' : 'warning';
</script>

<template>
    <HepaLayout title="Hostel Details Report" eyebrow="Reporting">
        <div class="mb-4 flex items-center justify-between">
            <div class="relative w-64 sm:w-80">
                <Search class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                <Input class="pl-9 h-9 bg-muted border-none placeholder:text-muted-foreground" placeholder="Search details..." />
            </div>
            <Button size="sm" class="gap-2">
                <Home class="size-4" /> Export Report
            </Button>
        </div>

        <AppDataCard title="Room and Occupant Details" icon="home" variant="section">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Block</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Room</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Student Name</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Matric No</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Check-in Date</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="r in details" :key="r.block + r.room" class="border-b last:border-0 group">
                            <td class="py-3 text-muted-foreground">
                                <Badge variant="secondary" class="text-[10px]">{{ r.block }}</Badge>
                            </td>
                            <td class="py-3 font-mono text-xs">{{ r.room }}</td>
                            <td class="py-3 font-medium">{{ r.student }}</td>
                            <td class="py-3 font-mono text-xs">{{ r.matricNo }}</td>
                            <td class="py-3 text-muted-foreground">{{ r.checkIn }}</td>
                            <td class="py-3">
                                <Badge :variant="statusVariant(r.status)" class="text-[10px] px-2">
                                    {{ r.status }}
                                </Badge>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppDataCard>
    </HepaLayout>
</template>
