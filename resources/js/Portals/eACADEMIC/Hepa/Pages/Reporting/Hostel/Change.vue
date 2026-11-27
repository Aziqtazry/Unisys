<script setup lang="ts">
import { ArrowLeftRight, Search } from '@lucide/vue';
import HepaLayout from '../../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';

const roomChanges = [
    { name: 'Ahmad Zaki bin Yusof', matricNo: '2022101105', from: 'B-201', to: 'C-304', date: '15 Jul 2026', approvedBy: 'Encik Rosli' },
    { name: 'Fatimah Zohra Abdullah', matricNo: '2022101106', from: 'A-108', to: 'C-108', date: '01 Aug 2026', approvedBy: 'Puan Zarina' },
    { name: 'Lim Hui Fen', matricNo: '2022101109', from: 'B-318', to: 'A-318', date: '20 Sep 2026', approvedBy: 'Encik Azman' },
    { name: 'Siti Zubaidah binti Ali', matricNo: '2022101110', from: 'C-207', to: 'B-207', date: '05 Sep 2026', approvedBy: 'Dr. Khairul' },
];
</script>

<template>
    <HepaLayout title="Room Change Report" eyebrow="Reporting">
        <div class="mb-4 flex items-center justify-between">
            <div class="relative w-64 sm:w-80">
                <Search class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                <Input class="pl-9 h-9 bg-muted border-none placeholder:text-muted-foreground" placeholder="Search room changes..." />
            </div>
            <Button size="sm" class="gap-2">
                <ArrowLeftRight class="size-4" /> Export Report
            </Button>
        </div>

        <AppDataCard title="Room Change History" icon="arrow-left-right" variant="section">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Student Name</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Matric No</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">From</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">To</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Date</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Approved By</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="r in roomChanges" :key="r.matricNo" class="border-b last:border-0 group">
                            <td class="py-3 font-medium">{{ r.name }}</td>
                            <td class="py-3 font-mono text-xs">{{ r.matricNo }}</td>
                            <td class="py-3 text-muted-foreground font-mono text-xs">{{ r.from }}</td>
                            <td class="py-3 font-mono text-xs">{{ r.to }}</td>
                            <td class="py-3 text-muted-foreground">{{ r.date }}</td>
                            <td class="py-3">{{ r.approvedBy }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppDataCard>
    </HepaLayout>
</template>
