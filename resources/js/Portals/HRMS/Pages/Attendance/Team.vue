<script setup lang="ts">
import { Eye, UsersRound } from '@lucide/vue';
import HRMSLayout from '../../Layouts/HRMSLayout.vue';
import StatusPill from '../../Components/StatusPill.vue';
import { Badge } from '@/Shared/Components/ui/badge';
import { Button } from '@/Shared/Components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/Shared/Components/ui/card';
import { Input } from '@/Shared/Components/ui/input';
import { Select } from '@/Shared/Components/ui/select';

const teamSummary = [
    { label: 'Direct reports', value: '8', helper: 'Under current superior' },
    { label: 'Present today', value: '7', helper: '1 on approved leave' },
    { label: 'Late today', value: '2', helper: 'Needs review' },
    { label: 'Missing punches', value: '1', helper: 'Awaiting correction' },
];

const employees = [
    { name: 'Nur Aisyah', staffNo: 'EMP-1007', department: 'Finance', in: '08:21 AM', out: '05:34 PM', status: 'Present', tone: 'green' as const },
    { name: 'Daniel Tan', staffNo: 'EMP-1011', department: 'Registry', in: '08:55 AM', out: '05:30 PM', status: 'Late', tone: 'yellow' as const },
    { name: 'Siti Mariam', staffNo: 'EMP-1016', department: 'HR', in: '08:18 AM', out: '-', status: 'Missing Out', tone: 'red' as const },
    { name: 'Farah Izzati', staffNo: 'EMP-1020', department: 'Library', in: '-', out: '-', status: 'On Leave', tone: 'blue' as const },
];
</script>

<template>
    <HRMSLayout title="Team Attendance">
        <section class="grid gap-4 md:grid-cols-4">
            <Card v-for="item in teamSummary" :key="item.label">
                <CardContent class="p-5">
                    <p class="text-sm font-medium text-muted-foreground">{{ item.label }}</p>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-card-foreground">{{ item.value }}</p>
                    <p class="mt-3 text-sm text-muted-foreground">{{ item.helper }}</p>
                </CardContent>
            </Card>
        </section>

        <section class="mt-6 grid gap-6 xl:grid-cols-[1fr_22rem]">
            <Card>
                <CardHeader class="flex-row items-center justify-between gap-4 space-y-0">
                    <div>
                        <CardTitle>Attendance under my supervision</CardTitle>
                        <p class="mt-1 text-sm text-muted-foreground">Superior/HOD view for employees assigned under the current reporting line.</p>
                    </div>
                    <Badge variant="info">Supervisor scope</Badge>
                </CardHeader>
                <CardContent>
                    <div class="mb-4 grid gap-3 md:grid-cols-[1fr_180px_180px]">
                        <Input placeholder="Search employee" />
                        <Select><option>Today</option><option>This week</option><option>This month</option></Select>
                        <Select><option>All statuses</option><option>Late</option><option>Missing punch</option><option>On leave</option></Select>
                    </div>

                    <div class="overflow-x-auto rounded-lg border border-border">
                        <table class="min-w-full text-left text-sm">
                            <thead class="bg-muted text-xs uppercase tracking-wide text-muted-foreground">
                                <tr>
                                    <th class="px-4 py-3">Employee</th>
                                    <th class="px-4 py-3">Department</th>
                                    <th class="px-4 py-3">Clock In</th>
                                    <th class="px-4 py-3">Clock Out</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border">
                                <tr v-for="employee in employees" :key="employee.staffNo" class="hover:bg-muted/60">
                                    <td class="px-4 py-4">
                                        <p class="font-semibold text-foreground">{{ employee.name }}</p>
                                        <p class="text-xs text-muted-foreground">{{ employee.staffNo }}</p>
                                    </td>
                                    <td class="px-4 py-4 text-muted-foreground">{{ employee.department }}</td>
                                    <td class="px-4 py-4 font-medium text-foreground">{{ employee.in }}</td>
                                    <td class="px-4 py-4 font-medium text-foreground">{{ employee.out }}</td>
                                    <td class="px-4 py-4"><StatusPill :tone="employee.tone">{{ employee.status }}</StatusPill></td>
                                    <td class="px-4 py-4 text-right">
                                        <Button variant="ghost" size="sm" type="button">
                                            <Eye class="h-4 w-4" />
                                            View
                                        </Button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </CardContent>
            </Card>

            <Card class="border-primary/15 bg-primary/5">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <UsersRound class="h-5 w-5 text-primary" />
                        Access rule placeholder
                    </CardTitle>
                </CardHeader>
                <CardContent class="space-y-3 text-sm text-muted-foreground">
                    <p>Superiors can view attendance only for employees under their reporting line.</p>
                    <div class="rounded-lg bg-background p-4">
                        <p class="font-semibold text-foreground">Future permission logic</p>
                        <p class="mt-1">Resolve direct reports from employee assignment/supervisor records, then filter attendance records by that employee scope.</p>
                    </div>
                    <Badge variant="muted">Prototype role: supervisor</Badge>
                </CardContent>
            </Card>
        </section>
    </HRMSLayout>
</template>
