<script setup lang="ts">
import { Search } from '@lucide/vue';
import HepaLayout from '../../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';

const summary = [
    { block: 'Block A', totalBeds: 200, occupied: 178, available: 18, maintenance: 4, rate: '89%' },
    { block: 'Block B', totalBeds: 200, occupied: 176, available: 22, maintenance: 2, rate: '88%' },
    { block: 'Block C', totalBeds: 150, occupied: 135, available: 13, maintenance: 2, rate: '90%' },
    { block: 'Block D', totalBeds: 150, occupied: 124, available: 25, maintenance: 1, rate: '83%' },
];
</script>

<template>
    <HepaLayout title="Hostel Summary Report" eyebrow="Reporting">
        <div class="mb-4 flex items-center justify-between">
            <div class="relative w-64 sm:w-80">
                <Search class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                <Input class="pl-9 h-9 bg-muted border-none placeholder:text-muted-foreground" placeholder="Search hostel data..." />
            </div>
            <Button size="sm" class="gap-2">
                Export Report
            </Button>
        </div>

        <AppDataCard title="Hostel Occupancy Summary" icon="building" variant="section">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Block</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground text-center">Total Beds</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground text-center">Occupied</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground text-center">Available</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground text-center">Maintenance</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground text-center">Rate</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="row in summary" :key="row.block" class="border-b last:border-0 group">
                            <td class="py-3 font-medium">{{ row.block }}</td>
                            <td class="py-3 text-center text-muted-foreground tabular-nums">{{ row.totalBeds }}</td>
                            <td class="py-3 text-center tabular-nums">{{ row.occupied }}</td>
                            <td class="py-3 text-center text-muted-foreground tabular-nums">{{ row.available }}</td>
                            <td class="py-3 text-center text-muted-foreground tabular-nums">{{ row.maintenance }}</td>
                            <td class="py-3 text-center font-semibold tabular-nums">{{ row.rate }}</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr class="border-b bg-muted/50 font-semibold">
                            <td class="py-3">Total</td>
                            <td class="py-3 text-center tabular-nums">700</td>
                            <td class="py-3 text-center tabular-nums">613</td>
                            <td class="py-3 text-center tabular-nums">78</td>
                            <td class="py-3 text-center tabular-nums">9</td>
                            <td class="py-3 text-center tabular-nums">87.6%</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </AppDataCard>
    </HepaLayout>
</template>
