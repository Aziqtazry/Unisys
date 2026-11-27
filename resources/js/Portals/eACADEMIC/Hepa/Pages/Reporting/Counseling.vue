<script setup lang="ts">
import { HeartHandshake, Search } from '@lucide/vue';
import HepaLayout from '../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';

const counselingReports = [
    { month: 'May 2026', totalSessions: 68, newApplications: 22, completed: 58, cancelled: 10 },
    { month: 'June 2026', totalSessions: 52, newApplications: 18, completed: 44, cancelled: 8 },
    { month: 'July 2026', totalSessions: 71, newApplications: 25, completed: 60, cancelled: 11 },
    { month: 'August 2026', totalSessions: 45, newApplications: 15, completed: 38, cancelled: 7 },
    { month: 'September 2026', totalSessions: 58, newApplications: 20, completed: 49, cancelled: 9 },
    { month: 'October 2026', totalSessions: 76, newApplications: 28, completed: 62, cancelled: 14 },
];
</script>

<template>
    <HepaLayout title="Counseling Reports" eyebrow="Reporting">
        <div class="mb-4 flex items-center justify-between">
            <div class="relative w-64 sm:w-80">
                <Search class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                <Input class="pl-9 h-9 bg-muted border-none placeholder:text-muted-foreground" placeholder="Search reports..." />
            </div>
            <Button size="sm" class="gap-2">
                <HeartHandshake class="size-4" /> Export Report
            </Button>
        </div>

        <AppDataCard title="Monthly Counseling Summary" icon="activity" variant="section">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Month</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground text-center">Total Sessions</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground text-center">New Applications</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground text-center">Completed</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground text-center">Cancelled</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="r in counselingReports" :key="r.month" class="border-b last:border-0 group">
                            <td class="py-3 font-medium">{{ r.month }}</td>
                            <td class="py-3 text-center font-semibold tabular-nums">{{ r.totalSessions }}</td>
                            <td class="py-3 text-center text-blue-600 font-semibold tabular-nums">{{ r.newApplications }}</td>
                            <td class="py-3 text-center text-emerald-600 font-semibold tabular-nums">{{ r.completed }}</td>
                            <td class="py-3 text-center text-red-600 font-semibold tabular-nums">{{ r.cancelled }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppDataCard>
    </HepaLayout>
</template>
