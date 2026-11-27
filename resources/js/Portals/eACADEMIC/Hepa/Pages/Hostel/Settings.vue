<script setup lang="ts">
import { Building2 } from '@lucide/vue';
import HepaLayout from '../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Badge } from '@/Shared/Components/ui/badge';

const hostelBlocks = [
    { block: 'Block A', totalBeds: 200, occupied: 186, maintenance: 8 },
    { block: 'Block B', totalBeds: 200, occupied: 178, maintenance: 4 },
    { block: 'Block C', totalBeds: 150, occupied: 142, maintenance: 6 },
    { block: 'Block D', totalBeds: 150, occupied: 130, maintenance: 3 },
    { block: 'Block E', totalBeds: 100, occupied: 88, maintenance: 2 },
];

const roomTypes = [
    { type: 'Single Room', description: 'Private room with study desk and wardrobe', rate: 'RM 1,200' },
    { type: 'Double Room', description: 'Shared room with 2 study desks and 2 wardrobes', rate: 'RM 750' },
    { type: 'Triple Room', description: 'Shared room with 3 study desks and 3 wardrobes', rate: 'RM 550' },
    { type: 'Quad Room', description: 'Shared room with 4 study desks and 4 wardrobes', rate: 'RM 400' },
];
</script>

<template>
    <HepaLayout title="Hostel Settings" eyebrow="Residential">
        <!-- Hostel Blocks -->
        <div class="mb-4">
            <AppDataCard title="Hostel Blocks" icon="building" variant="section" class="mb-4">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b">
                                <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Block</th>
                                <th class="pb-2 pt-1 text-center font-medium text-muted-foreground">Total Beds</th>
                                <th class="pb-2 pt-1 text-center font-medium text-muted-foreground">Occupied</th>
                                <th class="pb-2 pt-1 text-center font-medium text-muted-foreground">Maintenance</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="b in hostelBlocks" :key="b.block" class="border-b last:border-0">
                                <td class="py-3 font-medium">{{ b.block }}</td>
                                <td class="py-3 text-center text-muted-foreground tabular-nums">{{ b.totalBeds }}</td>
                                <td class="py-3 text-center tabular-nums">{{ b.occupied }}</td>
                                <td class="py-3 text-center">
                                    <Badge v-if="b.maintenance > 0" variant="warning" class="text-[10px] px-2">
                                        {{ b.maintenance }}
                                    </Badge>
                                    <span v-else class="text-muted-foreground">—</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </AppDataCard>
        </div>

        <!-- Room Types -->
        <AppDataCard title="Room Types" icon="home" variant="section">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Type</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Description</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Rate per Semester</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="rt in roomTypes" :key="rt.type" class="border-b last:border-0">
                            <td class="py-3 font-medium">
                                <Badge variant="secondary" class="text-[10px]">{{ rt.type }}</Badge>
                            </td>
                            <td class="py-3 text-muted-foreground">{{ rt.description }}</td>
                            <td class="py-3 font-semibold tabular-nums">{{ rt.rate }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppDataCard>
    </HepaLayout>
</template>
