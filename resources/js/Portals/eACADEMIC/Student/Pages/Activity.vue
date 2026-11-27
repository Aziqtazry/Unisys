<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import StudentLayout from '../Layouts/StudentLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Shared/Components/ui/card';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/Shared/Components/ui/table';
import { Badge } from '@/Shared/Components/ui/badge';
import { Trophy } from '@lucide/vue';

// Mock data
const activities = [
    {
        no: 1,
        session: '2023/2024 (Sem 1)',
        name: 'Leadership Camp 2023',
        date: '15 Nov 2023',
        leadership: 'Participant',
        organization: 'Student Council',
        participation: 'Faculty Level',
        award: 'None'
    },
    {
        no: 2,
        session: '2023/2024 (Sem 2)',
        name: 'Hackathon Kebangsaan 2024',
        date: '05 Mar 2024',
        leadership: 'Team Leader',
        organization: 'Computer Science Club',
        participation: 'National Level',
        award: '1st Runner Up'
    },
    {
        no: 3,
        session: '2024/2025 (Sem 1)',
        name: 'Community Service Outreach',
        date: '12 Sep 2024',
        leadership: 'Committee Member',
        organization: 'Volunteer Society',
        participation: 'University Level',
        award: 'Best Volunteer'
    },
    {
        no: 4,
        session: '2024/2025 (Sem 1)',
        name: 'Tech Talk: Future of AI',
        date: '20 Oct 2024',
        leadership: 'Participant',
        organization: 'IT Faculty',
        participation: 'Faculty Level',
        award: 'None'
    }
];
</script>

<template>
    <StudentLayout title="Activity" eyebrow="Main">
        <Head title="Activity" />

        <div class="mx-auto space-y-6">
            <Card>
                <CardHeader>
                    <div class="flex items-center gap-3">
                        <div class="p-2.5 bg-primary/10 rounded-xl shrink-0">
                            <Trophy class="size-6 text-primary" />
                        </div>
                        <div>
                            <CardTitle class="text-2xl">Student Activities Record</CardTitle>
                            <CardDescription class="mt-1">A comprehensive record of your co-curricular involvements, leadership roles, and achievements.</CardDescription>
                        </div>
                    </div>
                </CardHeader>
                <CardContent>
                    <div class="rounded-xl border bg-card overflow-hidden">
                        <Table>
                            <TableHeader>
                                <TableRow class="bg-muted/50 hover:bg-muted/50">
                                    <TableHead class="w-[60px] text-center font-semibold text-foreground">No</TableHead>
                                    <TableHead class="font-semibold text-foreground">SESSION / SEMESTER</TableHead>
                                    <TableHead class="font-semibold text-foreground min-w-[200px]">NAME OF ACTIVITY</TableHead>
                                    <TableHead class="font-semibold text-foreground">DATE</TableHead>
                                    <TableHead class="font-semibold text-foreground">LEADERSHIP</TableHead>
                                    <TableHead class="font-semibold text-foreground">ORGANIZATION</TableHead>
                                    <TableHead class="font-semibold text-foreground">PARTICIPATION</TableHead>
                                    <TableHead class="font-semibold text-foreground">AWARD</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow v-for="activity in activities" :key="activity.no" class="hover:bg-muted/30 transition-colors">
                                    <TableCell class="text-center font-medium">{{ activity.no }}</TableCell>
                                    <TableCell class="text-muted-foreground text-sm">{{ activity.session }}</TableCell>
                                    <TableCell class="font-semibold text-foreground">{{ activity.name }}</TableCell>
                                    <TableCell class="text-muted-foreground text-sm whitespace-nowrap">{{ activity.date }}</TableCell>
                                    <TableCell class="text-muted-foreground text-sm">{{ activity.leadership }}</TableCell>
                                    <TableCell class="text-muted-foreground text-sm">{{ activity.organization }}</TableCell>
                                    <TableCell>
                                        <Badge variant="outline" class="font-medium text-xs">{{ activity.participation }}</Badge>
                                    </TableCell>
                                    <TableCell>
                                        <Badge v-if="activity.award !== 'None'" variant="default" class="bg-amber-500 hover:bg-amber-600 text-white font-medium text-xs whitespace-nowrap shadow-sm">
                                            {{ activity.award }}
                                        </Badge>
                                        <span v-else class="text-muted-foreground/50 text-sm pl-4">-</span>
                                    </TableCell>
                                </TableRow>
                                <TableRow v-if="activities.length === 0">
                                    <TableCell colspan="8" class="h-32 text-center text-muted-foreground">
                                        No activities found.
                                    </TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>
                    </div>
                </CardContent>
            </Card>
        </div>
    </StudentLayout>
</template>
