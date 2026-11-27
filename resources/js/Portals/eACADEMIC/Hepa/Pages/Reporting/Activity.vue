<script setup lang="ts">
import { Building2, Search } from '@lucide/vue';
import HepaLayout from '../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Badge } from '@/Shared/Components/ui/badge';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';

const activities = [
    { name: 'Leadership Camp 2024', session: '2024/2025 Sem 1', participants: 120, disciplineCases: 2, hostelResidents: 85 },
    { name: 'Hackathon Kebangsaan', session: '2024/2025 Sem 1', participants: 85, disciplineCases: 0, hostelResidents: 40 },
    { name: 'Community Service Outreach', session: '2024/2025 Sem 2', participants: 60, disciplineCases: 1, hostelResidents: 35 },
    { name: 'Cultural Night Festival', session: '2023/2024 Sem 2', participants: 350, disciplineCases: 5, hostelResidents: 120 },
    { name: 'Sports Carnival 2025', session: '2024/2025 Sem 2', participants: 280, disciplineCases: 3, hostelResidents: 95 },
];
</script>

<template>
    <HepaLayout title="Activity Reports" eyebrow="Reporting">
        <div class="mb-4 flex items-center justify-between">
            <div class="relative w-64 sm:w-80">
                <Search class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                <Input class="pl-9 h-9 bg-muted border-none placeholder:text-muted-foreground" placeholder="Search activities..." />
            </div>
            <Button size="sm" class="gap-2">
                <Building2 class="size-4" /> Export Report
            </Button>
        </div>

        <AppDataCard title="Activity Overview" icon="building" variant="section">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b">
                        <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Activity Name</th>
                        <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Session</th>
                        <th class="pb-2 pt-1 text-left font-medium text-muted-foreground text-center">Participants</th>
                        <th class="pb-2 pt-1 text-left font-medium text-muted-foreground text-center">Discipline Cases</th>
                        <th class="pb-2 pt-1 text-left font-medium text-muted-foreground text-center">Hostel Residents</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="a in activities" :key="a.name" class="border-b last:border-0 group">
                        <td class="py-2.5 font-medium">{{ a.name }}</td>
                        <td class="py-2.5 text-muted-foreground">{{ a.session }}</td>
                        <td class="py-2.5 text-center font-semibold tabular-nums">{{ a.participants }}</td>
                        <td class="py-2.5 text-center">
                            <span v-if="a.disciplineCases > 3" class="text-red-600 font-semibold">{{ a.disciplineCases }}</span>
                            <span v-else-if="a.disciplineCases > 0" class="text-amber-600 font-semibold">{{ a.disciplineCases }}</span>
                            <span v-else class="text-muted-foreground">{{ a.disciplineCases }}</span>
                        </td>
                        <td class="py-2.5 text-center text-muted-foreground tabular-nums">{{ a.hostelResidents }}</td>
                    </tr>
                </tbody>
            </table>
        </AppDataCard>
    </HepaLayout>
</template>
