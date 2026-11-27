<script setup lang="ts">
import { Head, router, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { GraduationCap, LayoutDashboard, LogOut, ShieldCheck, Users } from '@lucide/vue';
import { Avatar, AvatarFallback } from '@/Shared/Components/ui/avatar';
import { Badge } from '@/Shared/Components/ui/badge';
import { Button } from '@/Shared/Components/ui/button';
import { Card, CardContent } from '@/Shared/Components/ui/card';

type PortalCard = {
    key: string;
    title: string;
    description: string;
    href: string;
    icon: typeof LayoutDashboard;
    color: string;
    visible: boolean;
};

const page = usePage();
const user = computed(() => (page.props.auth as any)?.user);
const employee = computed(() => user.value?.employee);
const roleName = computed(() => user.value?.roles?.[0]?.name);
const isStudent = computed(() => roleName.value === 'Student');

const initials = computed(() => {
    const name: string = user.value?.name ?? '?';
    return name.split(' ').map((w: string) => w[0]).slice(0, 2).join('').toUpperCase();
});

const portals = computed<PortalCard[]>(() => [
    {
        key: 'hrms',
        title: 'HRMS Portal',
        description: 'Leave, overtime, claims, training, payslips, and HR administration.',
        href: '/hrms/dashboard',
        icon: Users,
        color: '#3b82f6',
        visible: !isStudent.value, // staff only
    },
    {
        key: 'hepa',
        title: 'HEPA Portal',
        description: 'Student affairs — hostel, discipline, counseling, and activities.',
        href: '/eacademic/hepa/dashboard',
        icon: GraduationCap,
        color: '#10b981',
        visible: !isStudent.value && !!employee.value?.can_access_hepa,
    },
    {
        key: 'admin',
        title: 'Admin Portal',
        description: 'Academic administration — students, programmes, examinations, and settings.',
        href: '/eacademic/admin/dashboard',
        icon: ShieldCheck,
        color: '#6366f1',
        visible: !isStudent.value && !!employee.value?.can_access_admin,
    },
    {
        key: 'student',
        title: 'Student Portal',
        description: 'Course registration, results, payables, hostel, and student services.',
        href: '/eacademic/student/dashboard',
        icon: GraduationCap,
        color: '#f59e0b',
        visible: isStudent.value,
    },
]);

const visiblePortals = computed(() => portals.value.filter(p => p.visible));

const issuing = ref<string | null>(null);

async function enterPortal(portal: PortalCard) {
    issuing.value = portal.key;
    try {
        const response = await fetch('/portal/token', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content ?? '',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ portal: portal.key }),
        });
        if (!response.ok) throw new Error('Token issue failed');
        const data = await response.json();
        window.location.href = data.url;
    } catch {
        // Fallback: direct navigation (middleware still guards)
        window.location.href = portal.href;
    } finally {
        issuing.value = null;
    }
}

function logout() {
    router.post('/logout');
}
</script>

<template>
    <Head title="Select Portal" />

    <div class="flex min-h-screen flex-col bg-slate-50">
        <header class="flex items-center justify-between border-b bg-white px-6 py-4">
            <div class="flex items-center gap-3">
                <div class="flex size-9 items-center justify-center rounded-xl bg-slate-600 font-bold text-white">U</div>
                <div>
                    <p class="font-bold tracking-tight text-slate-950">UniSys</p>
                    <p class="text-xs text-muted-foreground">Campus Management Suite</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-right">
                    <p class="text-sm font-semibold text-slate-900">{{ user?.name }}</p>
                    <p class="text-xs text-muted-foreground">{{ employee?.position ?? user?.email }}</p>
                </div>
                <Avatar>
                    <AvatarFallback class="bg-slate-600 font-semibold text-white">{{ initials }}</AvatarFallback>
                </Avatar>
                <Button variant="ghost" size="icon" title="Sign out" @click="logout">
                    <LogOut class="size-4" />
                </Button>
            </div>
        </header>

        <main class="flex flex-1 items-center justify-center px-6 py-12">
            <div class="w-full max-w-3xl">
                <div class="text-center">
                    <h1 class="text-2xl font-bold tracking-tight text-slate-950">Welcome back, {{ user?.name?.split(' ')[0] }}</h1>
                    <p class="mt-1 text-sm text-muted-foreground">Select a portal to continue. Your access is based on your role and assignments.</p>
                </div>

                <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <button
                        v-for="portal in visiblePortals"
                        :key="portal.key"
                        type="button"
                        class="group block text-left transition hover:-translate-y-1"
                        :disabled="issuing !== null"
                        @click="enterPortal(portal)"
                    >
                        <Card class="h-full transition group-hover:shadow-lg" :style="{ borderTopColor: portal.color, borderTopWidth: '3px' }">
                            <CardContent class="flex h-full flex-col p-6">
                                <div
                                    class="flex size-11 items-center justify-center rounded-xl"
                                    :style="{ backgroundColor: portal.color + '1a', color: portal.color }"
                                >
                                    <component :is="portal.icon" class="size-5" />
                                </div>
                                <h2 class="mt-4 font-bold text-slate-950">{{ portal.title }}</h2>
                                <p class="mt-2 flex-1 text-sm leading-relaxed text-muted-foreground">{{ portal.description }}</p>
                                <p class="mt-4 text-sm font-semibold" :style="{ color: portal.color }">
                                    {{ issuing === portal.key ? 'Entering...' : 'Enter portal →' }}
                                </p>
                            </CardContent>
                        </Card>
                    </button>
                </div>

                <div class="mt-6 text-center">
                    <Badge variant="muted">
                        {{ visiblePortals.length }} portal{{ visiblePortals.length === 1 ? '' : 's' }} available for your account
                    </Badge>
                </div>
            </div>
        </main>
    </div>
</template>
