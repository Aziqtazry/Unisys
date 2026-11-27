<script setup lang="ts">
import { Wrench } from '@lucide/vue';
import HepaLayout from '../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';

const damageComplaintTypes = [
    { name: 'Broken Window', description: 'Cracked or shattered window glass in student room.', estimatedCost: 'RM 150 – RM 400' },
    { name: 'Leaking Faucet', description: 'Dripping or continuous water flow from bathroom or kitchen faucet.', estimatedCost: 'RM 50 – RM 150' },
    { name: 'Damaged Furniture', description: 'Broken chair, desk, wardrobe, or bed frame.', estimatedCost: 'RM 100 – RM 500' },
    { name: 'Electrical Fault', description: 'Malfunctioning sockets, lights, or ceiling fan.', estimatedCost: 'RM 80 – RM 300' },
    { name: 'Clogged Drainage', description: 'Blocked sink, toilet, or bathroom floor drain.', estimatedCost: 'RM 60 – RM 200' },
];
</script>

<template>
    <HepaLayout title="Damage Complaint Types" eyebrow="Hostel">
        <AppDataCard title="Damage Complaint Types" icon="activity" variant="section" class="w-full">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b text-left">
                            <th class="pb-3 pt-1 font-medium text-muted-foreground w-1/4">Type Name</th>
                            <th class="pb-3 pt-1 font-medium text-muted-foreground">Description</th>
                            <th class="pb-3 pt-1 font-medium text-muted-foreground w-40 text-center">Estimated Cost Range</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="item in damageComplaintTypes" :key="item.name" class="border-b last:border-0">
                            <td class="py-3 font-medium">{{ item.name }}</td>
                            <td class="py-3 text-muted-foreground">{{ item.description }}</td>
                            <td class="py-3 text-center">
                                <span class="font-mono text-xs">{{ item.estimatedCost }}</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppDataCard>
    </HepaLayout>
</template>
