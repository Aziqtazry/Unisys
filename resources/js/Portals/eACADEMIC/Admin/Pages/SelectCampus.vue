<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, Building2, Globe, MapPin } from '@lucide/vue';
import { Card, CardContent } from '@/Shared/Components/ui/card';

const campuses = [
    { id: 'main', name: 'Main Campus', location: 'Kuala Lumpur', icon: Building2 },
    { id: 'city', name: 'City Branch', location: 'Penang', icon: MapPin },
    { id: 'east', name: 'East Coast Campus', location: 'Terengganu', icon: Globe },
];
</script>

<template>
    <Head title="Select Campus" />

    <div class="flex min-h-screen items-center justify-center bg-background p-6">
        <div class="w-full max-w-4xl">
            <div class="mb-12 text-center">
                <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-2xl bg-primary text-primary-foreground shadow-lg shadow-primary/20">
                    <Building2 class="size-8" />
                </div>
                <h1 class="mb-3 text-3xl font-extrabold tracking-tight text-foreground">Welcome to eACADEMIC Admin</h1>
                <p class="text-lg text-muted-foreground">Please select your campus context to proceed to the dashboard.</p>
            </div>

            <div class="grid gap-6 md:grid-cols-3">
                <Link
                    v-for="campus in campuses"
                    :key="campus.id"
                    href="/eacademic/admin/dashboard"
                    class="group"
                >
                    <Card class="h-full transition-all group-hover:border-primary/30 group-hover:shadow-md group-hover:-translate-y-1">
                        <CardContent class="flex flex-col justify-between min-h-[200px] p-8">
                            <div>
                                <div class="mb-6 inline-flex h-12 w-12 items-center justify-center rounded-xl bg-muted">
                                    <component :is="campus.icon" class="size-6 text-muted-foreground group-hover:text-primary transition-colors" />
                                </div>
                                <h3 class="text-xl font-bold text-foreground">{{ campus.name }}</h3>
                                <p class="mt-1 text-sm font-medium text-muted-foreground">{{ campus.location }}</p>
                            </div>
                            <div class="flex items-center text-sm font-semibold text-primary opacity-0 transition-opacity group-hover:opacity-100">
                                Enter Workspace
                                <ArrowRight class="ml-2 size-4 transition-transform group-hover:translate-x-1" />
                            </div>
                        </CardContent>
                    </Card>
                </Link>
            </div>

            <div class="mt-12 text-center">
                <p class="text-sm text-muted-foreground">
                    Logged in via SSO as <span class="font-medium text-foreground">System Admin</span>
                </p>
            </div>
        </div>
    </div>
</template>
