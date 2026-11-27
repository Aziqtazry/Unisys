<script setup lang="ts">
import {
    Award,
    BookOpen,
    CalendarDays,
    ChartNoAxesColumn,
    ClipboardList,
    Calculator,
    FileSpreadsheet,
    LayoutDashboard,
    Replace,
    Send,
    Users,
    UserCheck,
} from '@lucide/vue';
import AdminLayout from '../Layouts/AdminLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Badge } from '@/Shared/Components/ui/badge';
import { Button } from '@/Shared/Components/ui/button';
import { Card, CardContent, CardHeader } from '@/Shared/Components/ui/card';
import { Item, ItemContent, ItemDescription, ItemMedia, ItemTitle } from '@/Shared/Components/ui/item';
import { Separator } from '@/Shared/Components/ui/separator';

const stats = [
    { label: 'Active Students', value: '14,203', helper: 'Across 42 active programmes', icon: Users },
    { label: 'Active Courses', value: '342', helper: 'Semester 1 Offerings', icon: BookOpen },
    { label: 'Pending Applications', value: '28', helper: 'CE/CT, Withdrawals, Transfers', icon: FileSpreadsheet },
    { label: 'Upcoming Exams', value: '12', helper: 'Papers scheduled next week', icon: CalendarDays },
];

const semesterMilestones = [
    { label: 'Academic Week', detail: 'Week 7 of 14', status: 'In Progress', tone: 'bg-blue-500' },
    { label: 'Add/Drop Period', detail: 'Closed for current semester', status: 'Closed', tone: 'bg-slate-400' },
    { label: 'Mid-Term Exams', detail: 'Starts in 12 days', status: 'Upcoming', tone: 'bg-amber-500' },
    { label: 'Final Exams', detail: 'Begins in 6 weeks', status: 'Scheduled', tone: 'bg-emerald-500' },
];

const modules = [
    { title: 'Student Directory', href: '/eacademic/admin/students/info', description: 'Search, view, and manage complete academic records and personal details of all students.', status: 'Manage', icon: Users },
    { title: 'Course Offerings', href: '/eacademic/admin/settings/courses/offerings', description: 'Configure active courses, set capacities, and assign lecturers for the upcoming semester.', status: 'Setup', icon: BookOpen },
    { title: 'Timetable Resolution', href: '/eacademic/admin/academics/timetable', description: 'Detect and resolve classroom or lecturer scheduling conflicts before the semester begins.', status: 'High Priority', icon: CalendarDays },
    { title: 'Generate GPA/CGPA', href: '/eacademic/admin/examination/generate-gpa', description: 'Run the end-of-semester batch process to calculate and publish student grades.', status: 'End of Sem', icon: Calculator },
    { title: 'Graduation Audit', href: '/eacademic/admin/reports/graduation', description: 'Review students who have met credit requirements and are eligible for the upcoming convocation.', status: 'Audit', icon: Award },
    { title: 'Approvals', href: '/eacademic/admin/students/programme-change', description: 'Review and approve programme changes, withdrawals, and CE/CT applications from students.', status: 'Review', icon: ClipboardList },
];
</script>

<template>
    <AdminLayout title="Dashboard" eyebrow="Academic Session 2026/2027 (Semester 1)">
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
                    <p class="text-2xl font-bold tracking-tight">{{ stat.value }}</p>
                    <p class="mt-1 text-xs text-muted-foreground">{{ stat.helper }}</p>
                </CardContent>
            </Card>
        </div>

        <!-- Two-column layout -->
        <div class="grid gap-4 lg:gap-6 lg:grid-cols-[3fr_2fr] mb-3 sm:mb-4">
            <!-- Semester at a glance -->
            <AppDataCard title="Semester at a Glance" icon="calendar" variant="section" class="h-full">
                <div class="space-y-3">
                    <div
                        v-for="milestone in semesterMilestones"
                        :key="milestone.label"
                        class="flex items-center justify-between rounded-lg bg-muted/50 p-4"
                    >
                        <div class="flex items-center gap-3">
                            <div class="flex items-center justify-center rounded-md bg-muted p-2">
                                <CalendarDays v-if="milestone.label.includes('Exam')" class="size-4 text-muted-foreground" />
                                <BookOpen v-else-if="milestone.label.includes('Drop')" class="size-4 text-muted-foreground" />
                                <LayoutDashboard v-else class="size-4 text-muted-foreground" />
                            </div>
                            <div>
                                <p class="font-semibold text-sm">{{ milestone.label }}</p>
                                <p class="text-xs text-muted-foreground">{{ milestone.detail }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span :class="['h-2 w-2 rounded-full', milestone.tone]" />
                            <Badge variant="outline" class="text-[10px]">{{ milestone.status }}</Badge>
                        </div>
                    </div>
                </div>
            </AppDataCard>

            <!-- Quick Stats -->
            <AppDataCard title="Quick Overview" icon="chart" variant="section" class="h-full">
                <div class="divide-y">
                    <Item as="div" class="w-full rounded-none border-0 text-left">
                        <ItemMedia class="hidden w-1 self-stretch rounded-r-full bg-blue-500 sm:flex" />
                        <ItemContent>
                            <ItemTitle class="text-sm">Programme Changes</ItemTitle>
                            <ItemDescription class="text-xs">12 pending applications</ItemDescription>
                        </ItemContent>
                        <Badge variant="destructive" class="text-[10px]">12</Badge>
                    </Item>
                    <Item as="div" class="w-full rounded-none border-0 text-left">
                        <ItemMedia class="hidden w-1 self-stretch rounded-r-full bg-amber-500 sm:flex" />
                        <ItemContent>
                            <ItemTitle class="text-sm">Withdrawals</ItemTitle>
                            <ItemDescription class="text-xs">3 students requesting withdrawal</ItemDescription>
                        </ItemContent>
                        <Badge variant="destructive" class="text-[10px]">3</Badge>
                    </Item>
                    <Item as="div" class="w-full rounded-none border-0 text-left">
                        <ItemMedia class="hidden w-1 self-stretch rounded-r-full bg-emerald-500 sm:flex" />
                        <ItemContent>
                            <ItemTitle class="text-sm">CE / CT Applications</ItemTitle>
                            <ItemDescription class="text-xs">8 credit exemption applications</ItemDescription>
                        </ItemContent>
                        <Badge variant="secondary" class="text-[10px]">8</Badge>
                    </Item>
                    <Item as="div" class="w-full rounded-none border-0 text-left">
                        <ItemMedia class="hidden w-1 self-stretch rounded-r-full bg-rose-500 sm:flex" />
                        <ItemContent>
                            <ItemTitle class="text-sm">Examination Applications</ItemTitle>
                            <ItemDescription class="text-xs">5 special exam requests pending</ItemDescription>
                        </ItemContent>
                        <Badge variant="secondary" class="text-[10px]">5</Badge>
                    </Item>
                </div>
            </AppDataCard>
        </div>

        <!-- Modules / Quick Actions -->
        <AppDataCard title="Workspace Modules" icon="grid" variant="section">
            <template #actions>
                <Badge variant="secondary" class="text-[10px]">{{ modules.length }} Modules</Badge>
            </template>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                <a
                    v-for="module in modules"
                    :key="module.href"
                    :href="module.href"
                    class="group flex flex-col gap-2 rounded-lg border p-4 transition-all hover:bg-muted/50 hover:shadow-sm"
                >
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center justify-center rounded-lg bg-muted p-2">
                            <component :is="module.icon" class="size-4 text-muted-foreground group-hover:text-primary transition-colors" />
                        </div>
                        <Badge
                            :variant="module.status === 'High Priority' ? 'destructive' : module.status === 'End of Sem' || module.status === 'Audit' ? 'default' : 'secondary'"
                            class="text-[10px]"
                        >
                            {{ module.status }}
                        </Badge>
                    </div>
                    <h3 class="font-semibold text-sm group-hover:text-primary transition-colors">{{ module.title }}</h3>
                    <p class="text-xs text-muted-foreground leading-relaxed">{{ module.description }}</p>
                </a>
            </div>
        </AppDataCard>
    </AdminLayout>
</template>
