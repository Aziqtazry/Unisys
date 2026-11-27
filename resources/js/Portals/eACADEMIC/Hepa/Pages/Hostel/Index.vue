<script setup lang="ts">
import { BedDouble, Users, DoorOpen, Wrench } from '@lucide/vue';
import HepaLayout from '../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Card, CardContent, CardHeader } from '@/Shared/Components/ui/card';

const stats = [
    { label: 'Total Beds', value: '700', icon: BedDouble },
    { label: 'Occupied', value: '613', icon: Users },
    { label: 'Available', value: '83', icon: DoorOpen },
    { label: 'Maintenance', value: '4', icon: Wrench },
];

const blockSummary = [
    { block: 'Block A', total: 200, occupied: 178, available: 18, maintenance: 4, rate: '89%' },
    { block: 'Block B', total: 200, occupied: 176, available: 22, maintenance: 2, rate: '88%' },
    { block: 'Block C', total: 150, occupied: 135, available: 13, maintenance: 2, rate: '90%' },
    { block: 'Block D', total: 150, occupied: 124, available: 25, maintenance: 1, rate: '83%' },
];
</script>

<template>
    <HepaLayout title="Hostel Overview" eyebrow="Hostel">
        <!-- Stat Cards -->
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-6">
            <Card v-for="stat in stats" :key="stat.label" class="shadow-sm">
                <CardHeader class="flex flex-row items-center justify-between pb-2">
                    <p class="text-sm font-medium text-muted-foreground">{{ stat.label }}</p>
                    <div class="flex items-center justify-center rounded-md bg-muted p-1.5">
                        <component :is="stat.icon" class="size-4 text-muted-foreground" />
                    </div>
                </CardHeader>
                <CardContent>
                    <p class="text-2xl font-bold tracking-tight">{{ stat.value }}</p>
                </CardContent>
            </Card>
        </div>

        <!-- Block Summary Table -->
        <AppDataCard title="Block Summary" icon="building" variant="section" class="w-full">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b text-left">
                            <th class="pb-3 pt-1 font-medium text-muted-foreground">Block</th>
                            <th class="pb-3 pt-1 font-medium text-muted-foreground w-28 text-center">Total Beds</th>
                            <th class="pb-3 pt-1 font-medium text-muted-foreground w-28 text-center">Occupied</th>
                            <th class="pb-3 pt-1 font-medium text-muted-foreground w-28 text-center">Available</th>
                            <th class="pb-3 pt-1 font-medium text-muted-foreground w-28 text-center">Maintenance</th>
                            <th class="pb-3 pt-1 font-medium text-muted-foreground w-28 text-center">Occupancy Rate</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="block in blockSummary" :key="block.block" class="border-b last:border-0">
                            <td class="py-3 font-medium">{{ block.block }}</td>
                            <td class="py-3 text-center text-muted-foreground">{{ block.total }}</td>
                            <td class="py-3 text-center">{{ block.occupied }}</td>
                            <td class="py-3 text-center text-muted-foreground">{{ block.available }}</td>
                            <td class="py-3 text-center text-muted-foreground">{{ block.maintenance }}</td>
                            <td class="py-3 text-center">
                                <span class="font-semibold tabular-nums">{{ block.rate }}</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppDataCard>
    </HepaLayout>
</template>
