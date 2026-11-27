<script setup lang="ts">
import { Search, User } from '@lucide/vue';
import HepaLayout from '../../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Badge } from '@/Shared/Components/ui/badge';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';

const students = [
    { name: 'Nurul Aisyah Binti Hassan', matricNo: '2022101101', block: 'Block A', room: 'A-201', checkIn: '01 Aug 2026', status: 'Resident' },
    { name: 'Muhammad Irfan bin Ali', matricNo: '2022101102', block: 'Block A', room: 'A-205', checkIn: '01 Aug 2026', status: 'Resident' },
    { name: 'Sarah Lim Wei Ling', matricNo: '2022101103', block: 'Block B', room: 'B-103', checkIn: '02 Aug 2026', status: 'Resident' },
    { name: 'Aminah binti Rahman', matricNo: '2022101104', block: 'Block B', room: 'B-112', checkIn: '02 Aug 2026', status: 'Resident' },
    { name: 'Ahmad Zaki bin Yusof', matricNo: '2022101105', block: 'Block C', room: 'C-304', checkIn: '03 Aug 2026', status: 'Resident' },
    { name: 'Fatimah Zohra Abdullah', matricNo: '2022101106', block: 'Block C', room: 'C-108', checkIn: '01 Aug 2026', status: 'Resident' },
    { name: 'Chong Wei Ming', matricNo: '2022101107', block: 'Block D', room: 'D-215', checkIn: '15 Jul 2026', status: 'Checked Out' },
    { name: 'Razif bin Ismail', matricNo: '2022101108', block: 'Block D', room: 'D-102', checkIn: '10 Jul 2026', status: 'Checked Out' },
];

const statusVariant = (s: string) => s === 'Resident' ? 'success' : 'muted';
</script>

<template>
    <HepaLayout title="Hostel Student List" eyebrow="Reporting">
        <div class="mb-4 flex items-center justify-between">
            <div class="relative w-64 sm:w-80">
                <Search class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                <Input class="pl-9 h-9 bg-muted border-none placeholder:text-muted-foreground" placeholder="Search students..." />
            </div>
            <Button size="sm" class="gap-2">
                <User class="size-4" /> Export List
            </Button>
        </div>

        <AppDataCard title="Hostel Resident Directory" icon="users" variant="section">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Student Name</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Matric No</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Block</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Room</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Check-in Date</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="s in students" :key="s.matricNo" class="border-b last:border-0 group">
                            <td class="py-3 font-medium">{{ s.name }}</td>
                            <td class="py-3 font-mono text-xs">{{ s.matricNo }}</td>
                            <td class="py-3 text-muted-foreground">{{ s.block }}</td>
                            <td class="py-3 font-mono text-xs">{{ s.room }}</td>
                            <td class="py-3 text-muted-foreground">{{ s.checkIn }}</td>
                            <td class="py-3">
                                <Badge :variant="statusVariant(s.status)" class="text-[10px] px-2">
                                    {{ s.status }}
                                </Badge>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppDataCard>
    </HepaLayout>
</template>
