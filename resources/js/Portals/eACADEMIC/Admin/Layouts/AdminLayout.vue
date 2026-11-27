<script setup lang="ts">
import {
    Award,
    Bell,
    BookOpen,
    Building2,
    CalendarDays,
    Calculator,
    ChartNoAxesColumn,
    ClipboardList,
    FileBadge,
    FileSpreadsheet,
    FileText,
    GraduationCap,
    LayoutDashboard,
    LogOut,
    MapPin,
    MoreHorizontal,
    Replace,
    Search,
    Send,
    Settings,
    UserCheck,
    UserCheck2,
    Users,
    UsersRound,
    ChevronRight,
    ChevronDown,
} from '@lucide/vue';
import type { Component } from 'vue';
import { computed, ref, onMounted } from 'vue';
import { router } from '@inertiajs/vue3';
import { Avatar, AvatarFallback, AvatarImage } from '@/Shared/Components/ui/avatar';
import { Badge } from '@/Shared/Components/ui/badge';
import {
    Breadcrumb,
    BreadcrumbItem,
    BreadcrumbLink,
    BreadcrumbList,
    BreadcrumbPage,
    BreadcrumbSeparator,
} from '@/Shared/Components/ui/breadcrumb';
import { Button } from '@/Shared/Components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuGroup,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/Shared/Components/ui/dropdown-menu';
import { HoverCard, HoverCardContent, HoverCardTrigger } from '@/Shared/Components/ui/hover-card';
import { Input } from '@/Shared/Components/ui/input';
import { Item, ItemContent, ItemDescription, ItemMedia, ItemTitle } from '@/Shared/Components/ui/item';
import { Kbd, KbdGroup } from '@/Shared/Components/ui/kbd';
import { Popover, PopoverContent, PopoverTrigger } from '@/Shared/Components/ui/popover';
import { ScrollArea } from '@/Shared/Components/ui/scroll-area';
import { Separator } from '@/Shared/Components/ui/separator';
import { Collapsible, CollapsibleContent, CollapsibleTrigger } from '@/Shared/Components/ui/collapsible';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarGroup,
    SidebarGroupContent,
    SidebarGroupLabel,
    SidebarHeader,
    SidebarInset,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    SidebarMenuSub,
    SidebarMenuSubButton,
    SidebarMenuSubItem,
    SidebarProvider,
    SidebarRail,
    SidebarTrigger,
} from '@/Shared/Components/ui/sidebar';

defineProps<{ title?: string; eyebrow?: string }>();

type NavChild = { label: string; href: string; badge?: string };
type NavItem = {
    label: string;
    href: string;
    icon: Component;
    badge?: string;
    children?: NavChild[];
};

type NavGroup = { label: string; items: NavItem[] };

const navGroups: NavGroup[] = [
    {
        label: 'Workspace',
        items: [
            { label: 'Dashboard', href: '/eacademic/admin/dashboard', icon: LayoutDashboard },
        ],
    },
    {
        label: 'Core Settings',
        items: [
            { label: 'Academic Calendar', href: '/eacademic/admin/settings/academic-calendar', icon: CalendarDays },
            { label: 'Session Intake', href: '/eacademic/admin/settings/session-intake', icon: BookOpen },
            { label: 'Faculty & Departments', href: '/eacademic/admin/settings/faculty', icon: Building2 },
            { label: 'Programmes', href: '/eacademic/admin/settings/programmes', icon: GraduationCap },
            {
                label: 'Courses & Modules',
                href: '/eacademic/admin/settings/courses',
                icon: BookOpen,
                children: [
                    { label: 'Course List', href: '/eacademic/admin/settings/courses/list' },
                    { label: 'Course Offerings', href: '/eacademic/admin/settings/courses/offerings' },
                    { label: 'Min/Max Credits', href: '/eacademic/admin/settings/courses/credits' },
                ],
            },
            { label: 'Course Exam Grades', href: '/eacademic/admin/settings/courses/grading', icon: FileBadge },
            { label: 'Classrooms / Venues', href: '/eacademic/admin/settings/classrooms', icon: MapPin },
            { label: 'User Groups', href: '/eacademic/admin/settings/user-groups', icon: UsersRound },
        ],
    },
    {
        label: 'Student Management',
        items: [
            { label: 'Student Info', href: '/eacademic/admin/students/info', icon: Users },
            { label: 'CE / CT', href: '/eacademic/admin/students/ce-ct', icon: FileSpreadsheet },
            { label: 'Programme Change', href: '/eacademic/admin/students/programme-change', icon: Replace, badge: '12' },
            { label: 'Withdrawals', href: '/eacademic/admin/students/withdrawals', icon: LogOut, badge: '3' },
            { label: 'Graduation Audit', href: '/eacademic/admin/students/graduation-audit', icon: Award },
        ],
    },
    {
        label: 'Academics & Teaching',
        items: [
            { label: 'Lecturers', href: '/eacademic/admin/academics/lecturers', icon: UserCheck },
            { label: 'Timetable', href: '/eacademic/admin/academics/timetable', icon: CalendarDays },
            { label: 'Teaching Eval', href: '/eacademic/admin/academics/evaluation', icon: ClipboardList },
            {
                label: 'Attendance',
                href: '/eacademic/admin/academics/attendance',
                icon: UserCheck2,
                children: [
                    { label: 'QR Code', href: '/eacademic/admin/academics/attendance/qr' },
                    { label: 'Student Records', href: '/eacademic/admin/academics/attendance/students' },
                ],
            },
        ],
    },
    {
        label: 'Examination',
        items: [
            { label: 'Exam Types', href: '/eacademic/admin/examination/types', icon: FileText },
            { label: 'Exam Centers', href: '/eacademic/admin/examination/centers', icon: MapPin },
            { label: 'Timetables', href: '/eacademic/admin/examination/timetables', icon: CalendarDays },
            { label: 'Applications', href: '/eacademic/admin/examination/applications', icon: Send },
            { label: 'Generate GPA/CGPA', href: '/eacademic/admin/examination/generate-gpa', icon: Calculator },
            { label: 'Pra-Senat', href: '/eacademic/admin/examination/pra-senat', icon: UsersRound },
        ],
    },
    {
        label: 'Policies',
        items: [
            { label: 'Attendance Policy', href: '/eacademic/admin/policies/attendance', icon: FileBadge },
            { label: 'Add/Drop Policy', href: '/eacademic/admin/policies/add-drop', icon: FileBadge },
            { label: 'Carry Mark Policy', href: '/eacademic/admin/policies/carry-mark', icon: FileBadge },
        ],
    },
    {
        label: 'Reports',
        items: [
            { label: 'Student Lists', href: '/eacademic/admin/reports/students', icon: ChartNoAxesColumn },
            { label: 'Examination', href: '/eacademic/admin/reports/examination', icon: ChartNoAxesColumn },
            { label: 'GPA / CGPA', href: '/eacademic/admin/reports/gpa', icon: ChartNoAxesColumn },
            { label: 'Graduation', href: '/eacademic/admin/reports/graduation', icon: ChartNoAxesColumn },
        ],
    },
];

const currentPath = computed(() => (typeof window === 'undefined' ? '/eacademic/admin/dashboard' : window.location.pathname));

const isItemActive = (item: NavItem) => {
    if (item.href === '/eacademic/admin/dashboard') return currentPath.value === item.href;
    return currentPath.value === item.href || currentPath.value.startsWith(`${item.href}/`);
};
const isChildActive = (href: string) => currentPath.value === href;

const activeParent = computed(() => {
    for (const group of navGroups) {
        const found = group.items.find(item => item.children?.some(child => isChildActive(child.href)));
        if (found) return found;
    }
    return null;
});

const navigate = (href: string) => {
    router.visit(href);
};

// Preserve sidebar scroll position across page navigations
if (typeof window !== 'undefined') {
    document.addEventListener('click', (e) => {
        const link = (e.target as HTMLElement).closest('a[href*="/eacademic/admin"]');
        if (link) {
            const el = document.getElementById('admin-sidebar-scroll');
            if (el) sessionStorage.setItem('admin-sidebar-scroll', String(el.scrollTop));
        }
    }, true);
}

onMounted(() => {
    const saved = sessionStorage.getItem('admin-sidebar-scroll');
    if (saved) {
        const el = document.getElementById('admin-sidebar-scroll');
        if (el) el.scrollTop = Number(saved);
    }
});

const sessions = [
    { label: '2026/2027 - Sem 1', active: true },
    { label: '2025/2026 - Sem 2', active: false },
    { label: '2025/2026 - Sem 1', active: false },
];

const campuses = [
    { label: 'Main Campus (K.L.)', active: true },
    { label: 'City Branch', active: false },
    { label: 'East Coast Campus', active: false },
];
</script>

<template>
    <SidebarProvider class="min-h-screen bg-background text-foreground">
        <Sidebar variant="inset" collapsible="icon" class="border-sidebar-border">
            <SidebarHeader class="pt-4">
                <SidebarMenu>
                    <SidebarMenuItem>
                        <DropdownMenu>
                            <DropdownMenuTrigger as-child>
                                <SidebarMenuButton size="lg" class="hover:bg-muted data-[state=open]:bg-muted">
                                    <div class="flex aspect-square size-8 items-center justify-center rounded-lg bg-indigo-500/10 text-indigo-600">
                                        <GraduationCap class="size-4" />
                                    </div>
                                    <div class="grid flex-1 text-left text-sm leading-tight">
                                        <span class="truncate font-semibold">Admin Portal</span>
                                        <span class="truncate text-xs text-muted-foreground">eACADEMIC</span>
                                    </div>
                                    <MoreHorizontal class="ml-auto text-muted-foreground" />
                                </SidebarMenuButton>
                            </DropdownMenuTrigger>
                            <DropdownMenuContent class="w-56" align="start" side="right">
                                <DropdownMenuLabel class="text-xs uppercase tracking-wider text-muted-foreground">Portals</DropdownMenuLabel>
                                <DropdownMenuSeparator />
                                <DropdownMenuGroup>
                                    <DropdownMenuItem as-child class="cursor-pointer">
                                        <a href="/eacademic/admin/dashboard">
                                            <span class="font-medium">Admin Portal</span>
                                        </a>
                                    </DropdownMenuItem>
                                </DropdownMenuGroup>
                            </DropdownMenuContent>
                        </DropdownMenu>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent class="px-2 overflow-y-auto" id="admin-sidebar-scroll">
                <SidebarGroup v-for="group in navGroups" :key="group.label" class="first:mt-0">
                    <SidebarGroupLabel class="text-xs font-semibold uppercase tracking-widest mt-4 mb-2">{{ group.label }}</SidebarGroupLabel>
                    <SidebarGroupContent>
                        <SidebarMenu>
                            <SidebarMenuItem v-for="item in group.items" :key="item.href">
                                <Collapsible
                                    v-if="item.children?.length"
                                    :default-open="isItemActive(item)"
                                    class="group/collapsible"
                                >
                                    <CollapsibleTrigger as-child>
                                        <SidebarMenuButton
                                            as="div"
                                            :is-active="isItemActive(item)"
                                            :tooltip="item.label"
                                            class="rounded-lg transition-all duration-200 cursor-pointer"
                                            :class="isItemActive(item) ? 'bg-primary text-primary-foreground font-semibold hover:bg-primary/90 shadow-sm' : ''"
                                        >
                                            <component :is="item.icon" />
                                            <span class="font-medium">{{ item.label }}</span>
                                            <Badge v-if="item.badge" variant="destructive" class="ml-auto h-5 px-1.5 text-[10px]">
                                                {{ item.badge }}
                                            </Badge>
                                            <div class="p-0.5 hover:bg-muted rounded-md transition-transform duration-200 flex items-center justify-center group-data-[state=open]/collapsible:rotate-90" :class="!item.badge ? 'ml-auto' : ''">
                                                <ChevronRight class="size-4" />
                                            </div>
                                        </SidebarMenuButton>
                                    </CollapsibleTrigger>
                                    <CollapsibleContent>
                                        <SidebarMenuSub class="pl-4 mt-1 border-l">
                                            <SidebarMenuSubItem v-for="child in item.children" :key="child.href">
                                                <SidebarMenuSubButton
                                                    as="a"
                                                    :href="child.href"
                                                    :is-active="isChildActive(child.href)"
                                                    class="rounded-md transition-all duration-200 h-auto py-1.5 flex items-start gap-2 w-full"
                                                    :class="isChildActive(child.href) ? 'bg-primary text-primary-foreground font-semibold hover:bg-primary/90 shadow-sm' : ''"
                                                >
                                                    <span class="leading-tight flex-1 min-w-0 break-words text-left mt-0.5">{{ child.label }}</span>
                                                    <Badge v-if="child.badge" variant="secondary" class="h-5 px-1.5 text-[10px] shrink-0 whitespace-nowrap">
                                                        {{ child.badge }}
                                                    </Badge>
                                                </SidebarMenuSubButton>
                                            </SidebarMenuSubItem>
                                        </SidebarMenuSub>
                                    </CollapsibleContent>
                                </Collapsible>
                                <!-- Regular nav item (no children) -->
                                <SidebarMenuButton
                                    v-else
                                    as="a"
                                    :href="item.href"
                                    :is-active="isItemActive(item)"
                                    :tooltip="item.label"
                                    class="rounded-lg transition-all duration-200 cursor-pointer"
                                    :class="isItemActive(item) ? 'bg-primary text-primary-foreground font-semibold hover:bg-primary/90 shadow-sm' : ''"
                                >
                                    <component :is="item.icon" />
                                    <span class="font-medium">{{ item.label }}</span>
                                    <Badge v-if="item.badge" variant="destructive" class="ml-auto h-5 px-1.5 text-[10px]">
                                        {{ item.badge }}
                                    </Badge>
                                </SidebarMenuButton>
                            </SidebarMenuItem>
                        </SidebarMenu>
                    </SidebarGroupContent>
                </SidebarGroup>
            </SidebarContent>

            <SidebarFooter class="p-4">
                <HoverCard>
                    <DropdownMenu>
                        <HoverCardTrigger as-child>
                            <DropdownMenuTrigger as-child>
                                <Button variant="ghost" class="w-full justify-start h-auto p-2 rounded-xl border border-transparent hover:border-border transition-all duration-300 group">
                                    <Avatar class="size-9 rounded-lg border transition-colors">
                                        <AvatarImage src="https://api.dicebear.com/7.x/notionists/svg?seed=Admin&backgroundColor=b6e3f4" />
                                        <AvatarFallback class="rounded-lg">SA</AvatarFallback>
                                    </Avatar>
                                    <div class="grid flex-1 text-left text-sm leading-tight ml-3">
                                        <span class="truncate font-semibold">System Admin</span>
                                        <span class="truncate text-xs text-muted-foreground">Administrator</span>
                                    </div>
                                    <MoreHorizontal class="size-4 text-muted-foreground transition-colors" />
                                </Button>
                            </DropdownMenuTrigger>
                        </HoverCardTrigger>
                        <DropdownMenuContent class="w-64 p-2 rounded-xl" side="right" align="end">
                            <div class="flex items-center gap-3 p-2 mb-2 rounded-lg bg-muted">
                                <Avatar class="size-10 rounded-lg">
                                    <AvatarImage src="https://api.dicebear.com/7.x/notionists/svg?seed=Admin&backgroundColor=b6e3f4" />
                                </Avatar>
                                <div class="flex flex-col">
                                    <p class="text-sm font-semibold">System Admin</p>
                                    <p class="text-xs text-muted-foreground">Administrator</p>
                                </div>
                            </div>
                            <DropdownMenuSeparator />
                            <DropdownMenuItem class="cursor-pointer rounded-md">
                                <UsersRound class="mr-2 size-4 text-muted-foreground" /> Profile
                            </DropdownMenuItem>
                            <DropdownMenuItem class="cursor-pointer rounded-md" @click="router.visit('/portal')">
                                <Settings class="mr-2 size-4 text-muted-foreground" /> Switch Portal
                            </DropdownMenuItem>
                            <DropdownMenuSeparator />
                            <DropdownMenuItem class="text-destructive focus:bg-destructive/10 cursor-pointer rounded-md" @click="router.post('/logout')">
                                <LogOut class="mr-2 size-4" /> Log out
                            </DropdownMenuItem>
                        </DropdownMenuContent>
                    </DropdownMenu>
                </HoverCard>
            </SidebarFooter>
            <SidebarRail class="bg-transparent" />
        </Sidebar>

        <SidebarInset class="flex-1 flex flex-col relative overflow-hidden bg-background">
            <header class="sticky top-0 z-30 flex h-16 shrink-0 items-center gap-4 border-b bg-background/95 px-6 backdrop-blur supports-[backdrop-filter]:bg-background/60 transition-all duration-300">
                <SidebarTrigger class="-ml-2 text-muted-foreground hover:text-foreground transition-colors" />

                <Separator orientation="vertical" class="h-6" />

                <Breadcrumb class="hidden md:flex">
                    <BreadcrumbList class="gap-1.5">
                        <template v-if="activeParent">
                            <BreadcrumbItem>
                                <span class="text-muted-foreground">{{ activeParent.label }}</span>
                            </BreadcrumbItem>
                            <BreadcrumbSeparator class="text-muted-foreground"><ChevronRight class="size-3.5" /></BreadcrumbSeparator>
                        </template>
                        <BreadcrumbItem>
                            <BreadcrumbPage class="font-medium">{{ title ?? 'Dashboard' }}</BreadcrumbPage>
                        </BreadcrumbItem>
                    </BreadcrumbList>
                </Breadcrumb>

                <div class="ml-auto flex items-center gap-3">
                    <!-- Session Switcher -->
                    <DropdownMenu>
                        <DropdownMenuTrigger as-child>
                            <Button variant="ghost" class="hidden lg:flex items-center gap-2 h-9 px-3 rounded-lg">
                                <div class="flex items-center justify-center rounded-md bg-muted p-1">
                                    <CalendarDays class="size-3.5 text-muted-foreground" />
                                </div>
                                <div class="text-left">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-muted-foreground leading-none">Session</p>
                                    <p class="text-xs font-semibold leading-tight">2026/2027 Sem 1</p>
                                </div>
                                <ChevronDown class="size-3.5 text-muted-foreground" />
                            </Button>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent align="end" class="w-56">
                            <DropdownMenuLabel class="text-xs uppercase tracking-wider text-muted-foreground">Academic Session</DropdownMenuLabel>
                            <DropdownMenuSeparator />
                            <DropdownMenuItem
                                v-for="session in sessions"
                                :key="session.label"
                                class="cursor-pointer rounded-md"
                                :class="session.active ? 'bg-muted font-medium' : ''"
                            >
                                {{ session.label }}
                            </DropdownMenuItem>
                        </DropdownMenuContent>
                    </DropdownMenu>

                    <!-- Campus Switcher -->
                    <DropdownMenu>
                        <DropdownMenuTrigger as-child>
                            <Button variant="ghost" class="hidden md:flex items-center gap-2 h-9 px-3 rounded-lg">
                                <div class="flex items-center justify-center rounded-md bg-muted p-1">
                                    <Building2 class="size-3.5 text-muted-foreground" />
                                </div>
                                <div class="text-left">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-muted-foreground leading-none">Campus</p>
                                    <p class="text-xs font-semibold leading-tight">Main Campus</p>
                                </div>
                                <ChevronDown class="size-3.5 text-muted-foreground" />
                            </Button>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent align="end" class="w-56">
                            <DropdownMenuLabel class="text-xs uppercase tracking-wider text-muted-foreground">Active Campus</DropdownMenuLabel>
                            <DropdownMenuSeparator />
                            <DropdownMenuItem as-child class="cursor-pointer rounded-md">
                                <a href="/eacademic/admin/select-campus" class="text-primary">← Back to Selection</a>
                            </DropdownMenuItem>
                            <DropdownMenuItem
                                v-for="campus in campuses"
                                :key="campus.label"
                                class="cursor-pointer rounded-md"
                                :class="campus.active ? 'bg-muted font-medium' : ''"
                            >
                                {{ campus.label }}
                            </DropdownMenuItem>
                        </DropdownMenuContent>
                    </DropdownMenu>

                    <!-- Search -->
                    <div class="relative hidden sm:block group">
                        <Search class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 size-4 text-muted-foreground transition-colors" />
                        <Input class="w-64 sm:w-80 pl-9 bg-muted border-none placeholder:text-muted-foreground focus-visible:ring-ring rounded-full h-9 transition-all duration-300" placeholder="Search students, courses..." />
                        <KbdGroup class="absolute right-2 top-1/2 -translate-y-1/2">
                            <Kbd>Ctrl</Kbd><Kbd>K</Kbd>
                        </KbdGroup>
                    </div>

                    <!-- Notifications -->
                    <Popover>
                        <PopoverTrigger as-child>
                            <Button variant="ghost" size="icon" class="relative text-muted-foreground hover:text-foreground rounded-full size-9">
                                <Bell class="size-4" />
                                <span class="absolute top-2 right-2 size-2 rounded-full bg-red-500 ring-2 ring-background"></span>
                            </Button>
                        </PopoverTrigger>
                        <PopoverContent align="end" class="w-80 rounded-xl p-0 shadow-xl overflow-hidden">
                            <div class="p-4 border-b flex items-center justify-between">
                                <p class="font-semibold">Notifications</p>
                                <Badge variant="secondary" class="text-xs">3 New</Badge>
                            </div>
                            <ScrollArea class="max-h-[300px]">
                                <Item as="button" class="relative w-full rounded-none border-0 text-left hover:bg-muted">
                                    <ItemMedia class="absolute left-0 top-1/2 h-8 w-1 -translate-y-1/2 rounded-r-full bg-primary" />
                                    <ItemContent class="pl-2">
                                        <ItemTitle>Programme change request</ItemTitle>
                                        <ItemDescription>12 pending programme change applications awaiting review.</ItemDescription>
                                        <ItemDescription class="mt-2 text-[10px]">10 min ago</ItemDescription>
                                    </ItemContent>
                                </Item>
                                <Separator />
                                <Item as="button" class="w-full rounded-none border-0 text-left hover:bg-muted">
                                    <ItemContent>
                                        <ItemTitle>Withdrawal requests</ItemTitle>
                                        <ItemDescription>3 student withdrawal requests need approval.</ItemDescription>
                                        <ItemDescription class="mt-2 text-[10px]">1 hour ago</ItemDescription>
                                    </ItemContent>
                                </Item>
                                <Separator />
                                <Item as="button" class="w-full rounded-none border-0 text-left hover:bg-muted">
                                    <ItemContent>
                                        <ItemTitle>GPA generation ready</ItemTitle>
                                        <ItemDescription>Semester GPA batch process available for execution.</ItemDescription>
                                        <ItemDescription class="mt-2 text-[10px]">3 hours ago</ItemDescription>
                                    </ItemContent>
                                </Item>
                            </ScrollArea>
                            <div class="p-2 border-t text-center">
                                <Button variant="ghost" size="sm" class="w-full text-xs">Mark all as read</Button>
                            </div>
                        </PopoverContent>
                    </Popover>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto w-full relative z-10">
                <div class="w-[90%] mx-auto p-4 sm:p-6 lg:p-8">
                    <div>
                        <slot />
                    </div>
                </div>
            </main>
        </SidebarInset>
    </SidebarProvider>
</template>
