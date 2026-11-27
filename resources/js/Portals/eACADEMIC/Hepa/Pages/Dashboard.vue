<script setup lang="ts">
import { ref } from 'vue';
import {
    Bell,
    Building2,
    CalendarDays,
    HeartHandshake,
    Scale,
    Shield,
    TrendingUp,
    UserPlus,
    BookOpen,
} from '@lucide/vue';
import HepaLayout from '../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Badge } from '@/Shared/Components/ui/badge';
import { Button } from '@/Shared/Components/ui/button';
import { Card, CardContent, CardHeader } from '@/Shared/Components/ui/card';
import { Item, ItemContent, ItemDescription, ItemMedia, ItemTitle } from '@/Shared/Components/ui/item';
import { Separator } from '@/Shared/Components/ui/separator';

const stats = [
    { label: 'Total Activities', value: '34', icon: BookOpen, tone: 'text-indigo-600' },
    { label: 'Hostel Occupancy', value: '85%', icon: Building2, tone: 'text-amber-600' },
    { label: 'Active Disciplines', value: '34', icon: Scale, tone: 'text-rose-600' },
    { label: 'Pending Counseling', value: '12', icon: HeartHandshake, tone: 'text-emerald-600' },
];

const recentActivities = ref([
    { id: 1, title: 'New hostel booking application', description: 'Ahmad Faiz submitted a hostel booking for Sem 5.', time: '15 min ago', type: 'Hostel', color: 'bg-amber-500' },
    { id: 2, title: 'Discipline complaint filed', description: 'Complaint #DCM-2024-034 submitted for review.', time: '2 hours ago', type: 'Discipline', color: 'bg-rose-500' },
    { id: 3, title: 'Counseling application received', description: 'Student requested counseling session for stress management.', time: '5 hours ago', type: 'Counseling', color: 'bg-emerald-500' },
    { id: 4, title: 'Room change request approved', description: 'Aisyah Putri moved from Room 204 to Room 108 Block B.', time: '1 day ago', type: 'Hostel', color: 'bg-amber-500' },
    { id: 5, title: 'Damage complaint reported', description: 'Broken window reported in Room 302, Block C.', time: '2 days ago', type: 'Hostel', color: 'bg-amber-500' },
]);

const hostelOverview = ref([
    { block: 'Block A', total: 200, occupied: 178, maintenance: 4 },
    { block: 'Block B', total: 200, occupied: 176, maintenance: 2 },
    { block: 'Block C', total: 150, occupied: 135, maintenance: 3 },
    { block: 'Block D', total: 150, occupied: 124, maintenance: 1 },
]);
</script>

<template>
    <HepaLayout title="Dashboard" eyebrow="Overview">
        <!-- Stat Cards -->
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-3 sm:mb-4">
            <Card v-for="stat in stats" :key="stat.label" class="shadow-sm">
                <CardHeader class="flex flex-row items-center justify-between pb-2">
                    <p class="text-sm font-medium text-muted-foreground">{{ stat.label }}</p>
                    <div class="flex items-center justify-center rounded-md bg-muted p-1.5">
                        <component :is="stat.icon" class="size-4 text-muted-foreground" />
                    </div>
                </CardHeader>
                <CardContent>
                    <div class="flex items-baseline gap-2">
                        <p class="text-2xl font-bold tracking-tight">{{ stat.value }}</p>
                        <component v-if="stat.icon === BookOpen" :is="TrendingUp" class="size-3 text-muted-foreground" />
                    </div>
                </CardContent>
            </Card>
        </div>

        <!-- Two-column layout -->
        <div class="grid gap-4 lg:gap-6 lg:grid-cols-[3fr_2fr] mb-3 sm:mb-4">
            <!-- Hostel Occupancy Overview -->
            <AppDataCard title="Hostel Occupancy Overview" icon="building" variant="section" class="h-full">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b text-left">
                                <th class="pb-2 pt-1 font-medium text-muted-foreground">Block</th>
                                <th class="pb-2 pt-1 font-medium text-muted-foreground text-center">Total Beds</th>
                                <th class="pb-2 pt-1 font-medium text-muted-foreground text-center">Occupied</th>
                                <th class="pb-2 pt-1 font-medium text-muted-foreground text-center">Maintenance</th>
                                <th class="pb-2 pt-1 font-medium text-muted-foreground text-center">Rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="block in hostelOverview" :key="block.block" class="border-b last:border-0">
                                <td class="py-2.5 font-medium">{{ block.block }}</td>
                                <td class="py-2.5 text-center text-muted-foreground">{{ block.total }}</td>
                                <td class="py-2.5 text-center">{{ block.occupied }}</td>
                                <td class="py-2.5 text-center">
                                    <Badge v-if="block.maintenance > 0" variant="outline" class="text-[10px]">{{ block.maintenance }}</Badge>
                                    <span v-else class="text-muted-foreground">—</span>
                                </td>
                                <td class="py-2.5 text-center">
                                    <span class="font-semibold tabular-nums">{{ Math.round((block.occupied / block.total) * 100) }}%</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </AppDataCard>

            <!-- Recent Activities -->
            <AppDataCard title="Recent Activities" icon="activity" variant="section" class="h-full">
                <template #actions>
                    <Badge variant="secondary" class="text-[10px]">{{ recentActivities.length }} Items</Badge>
                </template>
                <div class="divide-y">
                    <Item
                        v-for="activity in recentActivities"
                        :key="activity.id"
                        as="div"
                        class="w-full rounded-none border-0 text-left"
                    >
                        <ItemMedia class="hidden w-1 self-stretch rounded-r-full sm:flex" :class="activity.color" />
                        <ItemContent>
                            <div class="flex items-center gap-2 mb-1">
                                <Badge variant="outline" class="text-[9px] uppercase tracking-wider px-1.5 h-4">{{ activity.type }}</Badge>
                            </div>
                            <ItemTitle class="text-sm">{{ activity.title }}</ItemTitle>
                            <ItemDescription class="mt-0.5 text-xs">{{ activity.description }}</ItemDescription>
                            <ItemDescription class="mt-1.5 flex items-center gap-1 text-[10px]">
                                <CalendarDays class="size-3" /> {{ activity.time }}
                            </ItemDescription>
                        </ItemContent>
                    </Item>
                </div>
            </AppDataCard>
        </div>

        <!-- Quick Actions -->
        <AppDataCard title="Quick Actions" icon="activity" variant="section">
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                <a href="/eacademic/hepa/register-roles" class="flex flex-col items-center gap-2 rounded-lg border p-4 transition-all hover:bg-muted/50 hover:shadow-sm">
                    <div class="flex items-center justify-center rounded-lg bg-muted p-2"><UserPlus class="size-4 text-muted-foreground" /></div>
                    <span class="text-xs font-medium text-center">Register Roles</span>
                </a>
                <a href="/eacademic/hepa/discipline/complaint" class="flex flex-col items-center gap-2 rounded-lg border p-4 transition-all hover:bg-muted/50 hover:shadow-sm">
                    <div class="flex items-center justify-center rounded-lg bg-muted p-2"><Scale class="size-4 text-muted-foreground" /></div>
                    <span class="text-xs font-medium text-center">Discipline</span>
                </a>
                <a href="/eacademic/hepa/hostel/booking" class="flex flex-col items-center gap-2 rounded-lg border p-4 transition-all hover:bg-muted/50 hover:shadow-sm">
                    <div class="flex items-center justify-center rounded-lg bg-muted p-2"><Building2 class="size-4 text-muted-foreground" /></div>
                    <span class="text-xs font-medium text-center">Hostel</span>
                </a>
                <a href="/eacademic/hepa/counseling/application" class="flex flex-col items-center gap-2 rounded-lg border p-4 transition-all hover:bg-muted/50 hover:shadow-sm">
                    <div class="flex items-center justify-center rounded-lg bg-muted p-2"><HeartHandshake class="size-4 text-muted-foreground" /></div>
                    <span class="text-xs font-medium text-center">Counseling</span>
                </a>
                <a href="/eacademic/hepa/warden" class="flex flex-col items-center gap-2 rounded-lg border p-4 transition-all hover:bg-muted/50 hover:shadow-sm">
                    <div class="flex items-center justify-center rounded-lg bg-muted p-2"><Shield class="size-4 text-muted-foreground" /></div>
                    <span class="text-xs font-medium text-center">Warden</span>
                </a>
                <a href="/eacademic/hepa/reporting" class="flex flex-col items-center gap-2 rounded-lg border p-4 transition-all hover:bg-muted/50 hover:shadow-sm">
                    <div class="flex items-center justify-center rounded-lg bg-muted p-2"><Bell class="size-4 text-muted-foreground" /></div>
                    <span class="text-xs font-medium text-center">Reporting</span>
                </a>
            </div>
        </AppDataCard>
    </HepaLayout>
</template>
