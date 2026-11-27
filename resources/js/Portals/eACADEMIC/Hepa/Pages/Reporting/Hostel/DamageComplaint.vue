<script setup lang="ts">
import { Wrench, Search } from '@lucide/vue';
import HepaLayout from '../../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Badge } from '@/Shared/Components/ui/badge';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';

const complaints = [
    { id: 'DC-001', student: 'Nurul Aisyah Binti Hassan', block: 'Block A', room: 'A-201', damageType: 'Window Glass Broken', cost: 150, status: 'Pending' },
    { id: 'DC-002', student: 'Muhammad Irfan bin Ali', block: 'Block A', room: 'A-205', damageType: 'Door Hinge Damaged', cost: 85, status: 'Resolved' },
    { id: 'DC-003', student: 'Sarah Lim Wei Ling', block: 'Block B', room: 'B-103', damageType: 'Leaking Tap', cost: 200, status: 'Resolved' },
    { id: 'DC-004', student: 'Ahmad Zaki bin Yusof', block: 'Block C', room: 'C-304', damageType: 'Wall Damage', cost: 120, status: 'Pending' },
    { id: 'DC-005', student: 'Fatimah Zohra Abdullah', block: 'Block C', room: 'C-108', damageType: 'Electrical Outlet Fault', cost: 75, status: 'In Progress' },
];

const statusVariant = (s: string) => {
    if (s === 'Resolved') return 'success';
    if (s === 'In Progress') return 'secondary';
    return 'warning';
};
</script>

<template>
    <HepaLayout title="Damage Complaint Report" eyebrow="Reporting">
        <div class="mb-4 flex items-center justify-between">
            <div class="relative w-64 sm:w-80">
                <Search class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                <Input class="pl-9 h-9 bg-muted border-none placeholder:text-muted-foreground" placeholder="Search complaints..." />
            </div>
            <Button size="sm" class="gap-2">
                <Wrench class="size-4" /> Add Complaint
            </Button>
        </div>

        <AppDataCard title="Damage Complaint Records" icon="wrench" variant="section">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Complaint ID</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Student</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Block</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Room</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Damage Type</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Cost (RM)</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="c in complaints" :key="c.id" class="border-b last:border-0 group">
                            <td class="py-3 font-mono text-xs">{{ c.id }}</td>
                            <td class="py-3 font-medium">{{ c.student }}</td>
                            <td class="py-3 text-muted-foreground">{{ c.block }}</td>
                            <td class="py-3 font-mono text-xs">{{ c.room }}</td>
                            <td class="py-3">{{ c.damageType }}</td>
                            <td class="py-3 font-semibold tabular-nums">{{ c.cost.toLocaleString('en-MY') }}</td>
                            <td class="py-3">
                                <Badge :variant="statusVariant(c.status)" class="text-[10px] px-2">
                                    {{ c.status }}
                                </Badge>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppDataCard>
    </HepaLayout>
</template>
