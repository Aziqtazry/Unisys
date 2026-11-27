<script setup lang="ts">
import type { Component } from 'vue';
import {
    BriefcaseBusiness,
    GraduationCap,
    HeartHandshake,
    UserRound,
    ArrowRight,
    Shield,
} from '@lucide/vue';
import { Card, CardContent } from '@/Shared/Components/ui/card';
import { Badge } from '@/Shared/Components/ui/badge';

type Portal = {
    title: string;
    subtitle: string;
    description: string;
    href: string;
    icon: Component;
    accent: string;
};

const portals: Portal[] = [
    {
        title: 'HRMS',
        subtitle: 'Human Resources',
        description: 'Staff, HR, leave, overtime, medical claims, training, and HR reports.',
        href: '/hrms',
        icon: BriefcaseBusiness,
        accent: 'bg-blue-500/10 text-blue-600',
    },
    {
        title: 'eACADEMIC Admin',
        subtitle: 'Academic Administration',
        description: 'Academic administration, courses, exams, OBE, and reports.',
        href: '/eacademic/admin',
        icon: GraduationCap,
        accent: 'bg-indigo-500/10 text-indigo-600',
    },
    {
        title: 'eACADEMIC HEPA',
        subtitle: 'Student Affairs',
        description: 'Hostel, applications, rooms, check-in/out, and complaints.',
        href: '/eacademic/hepa',
        icon: HeartHandshake,
        accent: 'bg-emerald-500/10 text-emerald-600',
    },
    {
        title: 'eACADEMIC Student',
        subtitle: 'Student Portal',
        description: 'Student profile, registration, timetable, results, finance, and hostel.',
        href: '/eacademic/student',
        icon: UserRound,
        accent: 'bg-amber-500/10 text-amber-600',
    },
];
</script>

<template>
    <div class="min-h-screen bg-background flex flex-col">
        <!-- Top bar -->
        <header class="border-b bg-background/95 backdrop-blur supports-[backdrop-filter]:bg-background/60">
            <div class="w-[90%] mx-auto flex h-16 items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-primary text-primary-foreground">
                        <Shield class="size-5" />
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-muted-foreground">UniSys</p>
                        <p class="font-bold text-foreground leading-tight">Portal Selector</p>
                    </div>
                </div>
                <Badge variant="secondary" class="hidden sm:flex">4 Portals Available</Badge>
            </div>
        </header>

        <!-- Main content -->
        <main class="flex-1 flex items-center justify-center p-6">
            <div class="w-full max-w-5xl">
                <!-- Hero -->
                <div class="mb-12 text-center">
                    <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-2xl bg-primary text-primary-foreground shadow-lg shadow-primary/20">
                        <Shield class="size-8" />
                    </div>
                    <h1 class="mb-3 text-4xl font-extrabold tracking-tight text-foreground">Unified University System</h1>
                    <p class="mx-auto max-w-2xl text-lg text-muted-foreground leading-8">
                        A single platform with dedicated portals for academic administration, student affairs, human resources, and student self-service.
                    </p>
                </div>

                <!-- Portal cards -->
                <div class="grid gap-6 md:grid-cols-2">
                    <a
                        v-for="portal in portals"
                        :key="portal.href"
                        :href="portal.href"
                        class="group"
                    >
                        <Card class="h-full transition-all group-hover:border-primary/30 group-hover:shadow-md group-hover:-translate-y-1">
                            <CardContent class="flex flex-col min-h-[180px] p-6">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="flex items-center justify-center rounded-xl p-3" :class="portal.accent">
                                        <component :is="portal.icon" class="size-6" />
                                    </div>
                                    <ArrowRight class="size-5 text-muted-foreground opacity-0 transition-opacity group-hover:opacity-100" />
                                </div>
                                <div class="mt-4">
                                    <p class="text-xs font-semibold uppercase tracking-wider text-muted-foreground">{{ portal.subtitle }}</p>
                                    <h2 class="mt-1 text-xl font-bold text-foreground group-hover:text-primary transition-colors">{{ portal.title }}</h2>
                                    <p class="mt-2 text-sm leading-6 text-muted-foreground">{{ portal.description }}</p>
                                </div>
                            </CardContent>
                        </Card>
                    </a>
                </div>

                <!-- Footer -->
                <div class="mt-12 text-center">
                    <p class="text-sm text-muted-foreground">
                        Logged in via SSO as <span class="font-medium text-foreground">System User</span>
                    </p>
                </div>
            </div>
        </main>
    </div>
</template>
