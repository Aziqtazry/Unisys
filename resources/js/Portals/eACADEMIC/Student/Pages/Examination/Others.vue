<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import StudentLayout from '../../Layouts/StudentLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle, CardFooter } from '@/Shared/Components/ui/card';
import { Button } from '@/Shared/Components/ui/button';
import { Badge } from '@/Shared/Components/ui/badge';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/Shared/Components/ui/table';
import { FileSignature, Stethoscope, MapPin, ArrowRight, Clock } from '@lucide/vue';

// Mock data
const applications = [
    {
        title: 'Re-grading Appeal',
        description: 'Submit an appeal to review and re-grade your final examination paper.',
        icon: FileSignature,
        color: 'text-blue-500',
        bg: 'bg-blue-500/10',
        fee: 'RM 50.00 / Subject'
    },
    {
        title: 'Replacement Examination',
        description: 'Apply for a replacement exam if you missed the final exam due to valid medical reasons.',
        icon: Stethoscope,
        color: 'text-emerald-500',
        bg: 'bg-emerald-500/10',
        fee: 'Free'
    },
    {
        title: 'Change of Exam Venue',
        description: 'Request to sit for your examination at a different registered learning center.',
        icon: MapPin,
        color: 'text-purple-500',
        bg: 'bg-purple-500/10',
        fee: 'RM 20.00 / Request'
    }
];

const history = [
    {
        id: 'APP-2024-001',
        type: 'Replacement Examination',
        course: 'CSC1024',
        date: '10 May 2024',
        status: 'Approved',
        statusVariant: 'default' // for badge
    },
    {
        id: 'APP-2023-442',
        type: 'Re-grading Appeal',
        course: 'MAT1013',
        date: '15 Jan 2024',
        status: 'Rejected',
        statusVariant: 'destructive'
    },
    {
        id: 'APP-2024-118',
        type: 'Change of Exam Venue',
        course: 'All Subjects',
        date: '01 Jun 2024',
        status: 'Pending',
        statusVariant: 'secondary'
    }
] as const;
</script>

<template>
    <StudentLayout title="Other Examination Services"eyebrow="Examination">
        <Head title="Examination Services"/>

        <div class="mx-auto space-y-8">
            

            <!-- Application Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <Card v-for="app in applications":key="app.title"class="flex flex-col h-full hover:shadow-md transition-shadow">
                    <CardHeader>
                        <div class="flex items-center gap-3">
                            <div :class="['p-2.5 rounded-xl shrink-0', app.bg]">
                                <component :is="app.icon":class="['size-6', app.color]"/>
                            </div>
                            <CardTitle class="text-lg leading-tight">{{ app.title }}</CardTitle>
                        </div>
                    </CardHeader>
                    <CardContent class="flex-1">
                        <p class="text-sm text-muted-foreground">{{ app.description }}</p>
                    </CardContent>
                    <CardFooter class="flex items-center justify-between border-t pt-4 bg-muted/20">
                        <span class="text-xs font-medium text-muted-foreground">{{ app.fee }}</span>
                        <Button variant="ghost"size="sm"class="gap-1.5 h-8">
                            Apply <ArrowRight class="size-3.5"/>
                        </Button>
                    </CardFooter>
                </Card>
            </div>

            <!-- Application History -->
            <Card>
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <Clock class="size-5 text-primary"/>
                        Application History
                    </CardTitle>
                    <CardDescription>Track the status of your submitted appeals and requests.</CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="rounded-xl border bg-card overflow-hidden">
                        <Table>
                            <TableHeader>
                                <TableRow class="bg-muted/50">
                                    <TableHead class="w-[150px]">REF ID</TableHead>
                                    <TableHead>APPLICATION TYPE</TableHead>
                                    <TableHead>COURSE</TableHead>
                                    <TableHead>DATE SUBMITTED</TableHead>
                                    <TableHead class="text-right">STATUS</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow v-for="item in history":key="item.id"class="hover:bg-muted/30">
                                    <TableCell class="text-sm font-medium">{{ item.id }}</TableCell>
                                    <TableCell class="font-medium">{{ item.type }}</TableCell>
                                    <TableCell>{{ item.course }}</TableCell>
                                    <TableCell class="text-muted-foreground">{{ item.date }}</TableCell>
                                    <TableCell class="text-right">
                                        <Badge :variant="item.statusVariant === 'default' && item.status === 'Approved' ? 'default' : item.statusVariant"
                                               :class="{'bg-emerald-500 hover:bg-emerald-600': item.status === 'Approved'}">
                                            {{ item.status }}
                                        </Badge>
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
