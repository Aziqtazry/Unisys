<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import StudentLayout from '../../Layouts/StudentLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/Shared/Components/ui/table';
import { Badge } from '@/Shared/Components/ui/badge';
import { Button } from '@/Shared/Components/ui/button';
import { Download, CheckCircle2, AlertCircle, CalendarClock, MapPin } from '@lucide/vue';
import { Alert, AlertDescription, AlertTitle } from '@/Shared/Components/ui/alert';

// Mock data
const isEligible = true;

const exams = [
    {
        date: '20 May 2024 (Monday)',
        time: '09:00 AM - 12:00 PM',
        code: 'CSC1024',
        name: 'Programming Fundamentals',
        venue: 'Dewan Peperiksaan Utama (DPU)',
        seat: 'A-012'
    },
    {
        date: '22 May 2024 (Wednesday)',
        time: '02:00 PM - 05:00 PM',
        code: 'MAT1013',
        name: 'Discrete Mathematics',
        venue: 'Dewan Kuliah 1 (DK1)',
        seat: 'C-045'
    },
    {
        date: '24 May 2024 (Friday)',
        time: '09:00 AM - 11:00 AM',
        code: 'ENG1012',
        name: 'English for Academic Purposes',
        venue: 'Dewan Peperiksaan Utama (DPU)',
        seat: 'B-112'
    },
];
</script>

<template>
    <StudentLayout title="Final Examination"eyebrow="Examination">
        <Head title="Final Examination"/>

        <div class="mx-auto space-y-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                
                <Button v-if="isEligible"class="gap-2 w-full md:w-auto">
                    <Download class="size-4"/>
                    Download Exam Slip
                </Button>
            </div>

            <!-- Eligibility Alert -->
            <Alert v-if="isEligible"class="bg-emerald-500/10 text-emerald-600 border-emerald-500/20">
                <CheckCircle2 class="size-5 text-emerald-600"/>
                <AlertTitle class="font-semibold text-emerald-700">Eligible for Examination</AlertTitle>
                <AlertDescription class="text-emerald-600/90">
                    You have fulfilled all requirements (financial clearance and attendance > 80%) to sit for the final examination. Please print your exam slip before the first paper.
                </AlertDescription>
            </Alert>
            <Alert v-else variant="destructive">
                <AlertCircle class="size-5"/>
                <AlertTitle>Not Eligible</AlertTitle>
                <AlertDescription>
                    You are currently blocked from viewing your exam slip due to outstanding fees. Please settle your account balance at the Bursary immediately.
                </AlertDescription>
            </Alert>

            <!-- Timetable List -->
            <AppDataCard title="Examination Timetable" icon="calendar" variant="section">
                <div class="space-y-4">
                    <div class="hidden md:block">
                        <div class="rounded-xl border bg-card overflow-hidden">
                            <Table>
                                <TableHeader>
                                    <TableRow class="bg-muted/50">
                                        <TableHead class="w-[200px]">DATE & TIME</TableHead>
                                        <TableHead>COURSE</TableHead>
                                        <TableHead>VENUE</TableHead>
                                        <TableHead class="w-[100px] text-center">SEAT NO.</TableHead>
                                    </TableRow>
                                </TableHeader>
                                <TableBody>
                                    <TableRow v-for="exam in exams":key="exam.code"class="hover:bg-muted/30">
                                        <TableCell>
                                            <div class="font-medium">{{ exam.date }}</div>
                                            <div class="text-sm text-muted-foreground flex items-center gap-1 mt-0.5">
                                                <CalendarClock class="size-3"/>
                                                {{ exam.time }}
                                            </div>
                                        </TableCell>
                                        <TableCell>
                                            <div class="font-bold">{{ exam.code }}</div>
                                            <div class="text-sm text-muted-foreground">{{ exam.name }}</div>
                                        </TableCell>
                                        <TableCell>
                                            <div class="flex items-center gap-1.5 text-sm">
                                                <MapPin class="size-4 text-muted-foreground"/>
                                                {{ exam.venue }}
                                            </div>
                                        </TableCell>
                                        <TableCell class="text-center">
                                            <Badge variant="outline"class="text-sm bg-background">{{ exam.seat }}</Badge>
                                        </TableCell>
                                    </TableRow>
                                </TableBody>
                            </Table>
                        </div>
                    </div>

                    <!-- Mobile view cards -->
                    <div class="grid grid-cols-1 gap-4 md:hidden">
                        <div v-for="exam in exams" :key="exam.code" class="p-4 rounded-xl border bg-card space-y-3">
                            <div class="flex justify-between items-start gap-2">
                                <div>
                                    <div class="font-bold">{{ exam.code }}</div>
                                    <div class="text-sm text-muted-foreground line-clamp-1">{{ exam.name }}</div>
                                </div>
                                <Badge variant="outline" class="shrink-0">{{ exam.seat }}</Badge>
                            </div>
                            <div class="grid grid-cols-1 gap-2 pt-2 border-t">
                                <div class="flex items-center gap-2 text-sm">
                                    <CalendarClock class="size-4 text-muted-foreground"/>
                                    <span class="font-medium">{{ exam.date }}</span>
                                </div>
                                <div class="flex items-center gap-2 text-sm text-muted-foreground pl-6">
                                    {{ exam.time }}
                                </div>
                                <div class="flex items-center gap-2 text-sm mt-1">
                                    <MapPin class="size-4 text-muted-foreground"/>
                                    <span>{{ exam.venue }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </AppDataCard>

        </div>
    </StudentLayout>
</template>
