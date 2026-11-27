<script setup lang="ts">
import { UserMinus, Search } from '@lucide/vue';
import HepaLayout from '../../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';

const unreside = [
    { name: 'Chong Wei Ming', matricNo: '2022101107', block: 'Block D', room: 'D-215', checkOut: '15 Oct 2026', reason: 'Graduated' },
    { name: 'Razif bin Ismail', matricNo: '2022101108', block: 'Block D', room: 'D-102', checkOut: '10 Oct 2026', reason: 'Moved out of state' },
    { name: 'Lim Hui Fen', matricNo: '2022101109', block: 'Block A', room: 'A-318', checkOut: '05 Oct 2026', reason: 'Transferred to external hostel' },
    { name: 'Siti Zubaidah binti Ali', matricNo: '2022101110', block: 'Block B', room: 'B-207', checkOut: '28 Sep 2026', reason: 'Medical reasons' },
    { name: 'Farhan bin Kamal', matricNo: '2022101111', block: 'Block C', room: 'C-115', checkOut: '20 Sep 2026', reason: 'Academic dismissal' },
];
</script>

<template>
    <HepaLayout title="Unreside Students" eyebrow="Reporting">
        <div class="mb-4 flex items-center justify-between">
            <div class="relative w-64 sm:w-80">
                <Search class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                <Input class="pl-9 h-9 bg-muted border-none placeholder:text-muted-foreground" placeholder="Search unreside students..." />
            </div>
            <Button size="sm" class="gap-2">
                <UserMinus class="size-4" /> Generate Report
            </Button>
        </div>

        <AppDataCard title="Students Who Have Checked Out" icon="user-x" variant="section">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Student Name</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Matric No</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Block</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Room</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Check-out Date</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Reason</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="s in unreside" :key="s.matricNo" class="border-b last:border-0 group">
                            <td class="py-3 font-medium">{{ s.name }}</td>
                            <td class="py-3 font-mono text-xs">{{ s.matricNo }}</td>
                            <td class="py-3 text-muted-foreground">{{ s.block }}</td>
                            <td class="py-3 font-mono text-xs">{{ s.room }}</td>
                            <td class="py-3 text-muted-foreground">{{ s.checkOut }}</td>
                            <td class="py-3">{{ s.reason }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppDataCard>
    </HepaLayout>
</template>
