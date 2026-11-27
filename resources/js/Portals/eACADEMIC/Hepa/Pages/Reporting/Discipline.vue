<script setup lang="ts">
import { Scale, Search } from '@lucide/vue';
import HepaLayout from '../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';

const disciplineData = [
    { month: 'May 2026', totalCases: 28, pending: 5, resolved: 21, escalated: 2 },
    { month: 'June 2026', totalCases: 22, pending: 3, resolved: 18, escalated: 1 },
    { month: 'July 2026', totalCases: 31, pending: 7, resolved: 22, escalated: 2 },
    { month: 'August 2026', totalCases: 19, pending: 4, resolved: 13, escalated: 2 },
    { month: 'September 2026', totalCases: 25, pending: 6, resolved: 17, escalated: 2 },
    { month: 'October 2026', totalCases: 31, pending: 8, resolved: 19, escalated: 4 },
];
</script>

<template>
    <HepaLayout title="Discipline Reports" eyebrow="Reporting">
        <div class="mb-4 flex items-center justify-between">
            <div class="relative w-64 sm:w-80">
                <Search class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                <Input class="pl-9 h-9 bg-muted border-none placeholder:text-muted-foreground" placeholder="Search reports..." />
            </div>
            <Button size="sm" class="gap-2">
                <Scale class="size-4" /> Export Report
            </Button>
        </div>

        <AppDataCard title="Monthly Discipline Breakdown" icon="file" variant="section">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Month</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground text-center">Total Cases</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground text-center">Pending</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground text-center">Resolved</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground text-center">Escalated</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="r in disciplineData" :key="r.month" class="border-b last:border-0 group">
                            <td class="py-3 font-medium">{{ r.month }}</td>
                            <td class="py-3 text-center font-semibold tabular-nums">{{ r.totalCases }}</td>
                            <td class="py-3 text-center text-amber-600 font-semibold tabular-nums">{{ r.pending }}</td>
                            <td class="py-3 text-center text-emerald-600 font-semibold tabular-nums">{{ r.resolved }}</td>
                            <td class="py-3 text-center text-red-600 font-semibold tabular-nums">{{ r.escalated }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppDataCard>
    </HepaLayout>
</template>
