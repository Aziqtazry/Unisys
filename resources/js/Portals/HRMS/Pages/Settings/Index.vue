<script setup lang="ts">
import HRMSLayout from '../../Layouts/HRMSLayout.vue';
import { Card, CardContent } from '@/Shared/Components/ui/card';
import { Badge } from '@/Shared/Components/ui/badge';
import {
    Building2,
    CalendarCheck,
    Hospital,
    Clock3,
    Star,
    ClipboardList,
    Settings,
    ShieldCheck,
} from '@lucide/vue';

type SettingCard = {
    title: string;
    description: string;
    href: string;
    icon: typeof Building2;
    status: string;
    tabs: string[];
};

const cards: SettingCard[] = [
    {
        title: 'Organization',
        description: 'Staff categories, positions, job grades, and sections.',
        href: '/hrms/settings/organization',
        icon: Building2,
        status: 'Parameters',
        tabs: ['Categories', 'Positions', 'Job Grades', 'Sections'],
    },
    {
        title: 'Leave',
        description: 'Leave types, annual entitlements, and special leave rules.',
        href: '/hrms/settings/leave',
        icon: CalendarCheck,
        status: 'Parameters',
        tabs: ['Leave Types', 'Annual Entitlements', 'Special Leaves'],
    },
    {
        title: 'Benefits',
        description: 'Medical claim entitlement matrix by type, job grade, and marital status.',
        href: '/hrms/settings/benefits',
        icon: Hospital,
        status: 'Parameters',
        tabs: ['Entitlement Rules'],
    },
    {
        title: 'Overtime & Training',
        description: 'Overtime rates and training allowance configuration.',
        href: '/hrms/settings/overtime-training',
        icon: Clock3,
        status: 'Parameters',
        tabs: ['Overtime Types', 'Training Allowances'],
    },
    {
        title: 'Calendar & Providers',
        description: 'Shifts, public holidays, and approved medical providers.',
        href: '/hrms/settings/calendar',
        icon: CalendarCheck,
        status: 'Parameters',
        tabs: ['Shifts', 'Public Holidays', 'Hospitals/Clinics'],
    },
    {
        title: 'KPI Settings',
        description: 'Define KPI forms, questions, scoring, and target staff categories.',
        href: '/hrms/settings/kpi',
        icon: Star,
        status: 'HR Only',
        tabs: ['KPI Builder'],
    },
    {
        title: 'Attendance Settings',
        description: 'Clock-in rules, work hours, shift matching, and attendance policies.',
        href: '/hrms/settings/attendance',
        icon: ClipboardList,
        status: 'HR Only',
        tabs: ['Policies'],
    },
    {
        title: 'System',
        description: 'Application configuration, workflow defaults, and announcements.',
        href: '/hrms/settings/system',
        icon: Settings,
        status: 'System',
        tabs: ['General', 'Announcements'],
    },
    {
        title: 'Roles & Permissions',
        description: 'Control which pages each role can access and manage permissions.',
        href: '/hrms/roles-permissions',
        icon: ShieldCheck,
        status: 'System',
        tabs: ['Roles', 'Permissions'],
    },
];
</script>

<template>
    <HRMSLayout title="HR Settings">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">HR Settings</h1>
                <p class="mt-1 text-sm text-muted-foreground">Configure organization structure, leave rules, benefits, performance metrics, and system settings.</p>
            </div>
        </div>

        <section class="mt-6">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <a
                    v-for="card in cards"
                    :key="card.href"
                    :href="card.href"
                    class="group block transition hover:-translate-y-0.5"
                >
                    <Card class="h-full transition group-hover:border-primary/30 group-hover:shadow-md">
                        <CardContent class="p-5 flex flex-col">
                            <div class="flex items-start justify-between gap-3">
                                <component :is="card.icon" class="size-5 text-primary shrink-0 mt-0.5" />
                                <Badge variant="muted">{{ card.status }}</Badge>
                            </div>
                            <h3 class="mt-3 font-semibold text-card-foreground group-hover:text-primary">{{ card.title }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-muted-foreground">{{ card.description }}</p>
                            <div class="mt-3 flex flex-wrap gap-1.5">
                                <span
                                    v-for="tab in card.tabs"
                                    :key="tab"
                                    class="rounded-md bg-muted px-2 py-0.5 text-xs text-muted-foreground"
                                >
                                    {{ tab }}
                                </span>
                            </div>
                        </CardContent>
                    </Card>
                </a>
            </div>
        </section>
    </HRMSLayout>
</template>
