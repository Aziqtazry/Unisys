<script setup lang="ts">
import {
    Bell,
    Building2,
    ChevronRight,
    ClipboardList,
    FileBarChart,
    HeartHandshake,
    Home,
    LogOut,
    MoreHorizontal,
    Search,
    Settings,
    Shield,
    UserPlus,
    UsersRound,
    BookOpen,
    Scale,
    Wallet,
} from '@lucide/vue';
import type { Component } from 'vue';
import { computed, onMounted } from 'vue';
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

type NavItem = {
    label: string;
    href: string;
    icon: Component;
    badge?: string;
    children?: { label: string; href: string; badge?: string; children?: { label: string; href: string; badge?: string }[] }[];
};

const prefix = '/eacademic/hepa';

const navItems: NavItem[] = [
    { label: 'Dashboard', href: `${prefix}/dashboard`, icon: Home },
    { label: 'Register Roles', href: `${prefix}/register-roles`, icon: UserPlus },
    { label: 'Activity', href: `${prefix}/activity`, icon: BookOpen, badge: '1' },
    {
        label: 'Discipline',
        href: `${prefix}/discipline`,
        icon: Scale,
        badge: '3',
        children: [
            { label: 'Discipline Type', href: `${prefix}/discipline/type` },
            { label: 'Detail', href: `${prefix}/discipline/detail`, badge: '1' },
            { label: 'Complaint Type', href: `${prefix}/discipline/complaint-type` },
            { label: 'Complaint', href: `${prefix}/discipline/complaint`, badge: '2' },
        ],
    },
    {
        label: 'Hostel',
        href: `${prefix}/hostel`,
        icon: Building2,
        children: [
            { label: 'Settings', href: `${prefix}/hostel/settings` },
            { label: 'New Student', href: `${prefix}/hostel/new-student` },
            { label: 'Booking', href: `${prefix}/hostel/booking` },
            { label: 'Check In / Check Out', href: `${prefix}/hostel/check-in-out` },
            { label: 'Change', href: `${prefix}/hostel/change` },
            { label: 'Damage Complaint Type', href: `${prefix}/hostel/damage-complaint-type` },
            { label: 'Damage Complaint', href: `${prefix}/hostel/damage-complaint` },
        ],
    },
    {
        label: 'Counseling',
        href: `${prefix}/counseling`,
        icon: HeartHandshake,
        badge: '1',
        children: [
            { label: 'Counseling Issue', href: `${prefix}/counseling/issue` },
            { label: 'Counselor', href: `${prefix}/counseling/counselor` },
            { label: 'Application', href: `${prefix}/counseling/application`, badge: '1' },
            { label: 'Timetable', href: `${prefix}/counseling/timetable` },
        ],
    },
    { label: 'Warden', href: `${prefix}/warden`, icon: Shield },
    { label: 'Payables', href: `${prefix}/payables`, icon: Wallet },
    {
        label: 'Reporting',
        href: `${prefix}/reporting`,
        icon: FileBarChart,
        children: [
            { label: 'Activity', href: `${prefix}/reporting/activity` },
            { label: 'Discipline', href: `${prefix}/reporting/discipline` },
            { label: 'Counseling', href: `${prefix}/reporting/counseling` },
            {
                label: 'Hostel',
                href: `${prefix}/reporting/hostel/summary`,
                children: [
                    { label: 'Summary', href: `${prefix}/reporting/hostel/summary` },
                    { label: 'List Student', href: `${prefix}/reporting/hostel/list-student` },
                    { label: 'Baitulmal', href: `${prefix}/reporting/hostel/baitulmal` },
                    { label: 'Unreside', href: `${prefix}/reporting/hostel/unreside` },
                    { label: 'Assigned', href: `${prefix}/reporting/hostel/assigned` },
                    { label: 'Check-In', href: `${prefix}/reporting/hostel/check-in` },
                    { label: 'Check-Out', href: `${prefix}/reporting/hostel/check-out` },
                    { label: 'Details', href: `${prefix}/reporting/hostel/details` },
                    { label: 'Room Change', href: `${prefix}/reporting/hostel/change` },
                    { label: 'Damage Complaint', href: `${prefix}/reporting/hostel/damage-complaint` },
                ],
            },
        ],
    },
];

const currentPath = computed(() => (typeof window === 'undefined' ? `${prefix}/dashboard` : window.location.pathname));
const isItemActive = (item: NavItem) => currentPath.value === item.href || currentPath.value.startsWith(`${item.href}/`);
const isChildActive = (href: string) => currentPath.value === href;

const activeParent = computed(() => {
    return navItems.find(item => item.children?.some(child => isChildActive(child.href)));
});

const navigate = (href: string) => {
    router.visit(href);
};

// Preserve sidebar scroll position across page navigations
if (typeof window !== 'undefined') {
    document.addEventListener('click', (e) => {
        const link = (e.target as HTMLElement).closest('a[href*="/eacademic/hepa"]');
        if (link) {
            const el = document.getElementById('hepa-sidebar-scroll');
            if (el) sessionStorage.setItem('hepa-sidebar-scroll', String(el.scrollTop));
        }
    }, true);
}

onMounted(() => {
    const saved = sessionStorage.getItem('hepa-sidebar-scroll');
    if (saved) {
        const el = document.getElementById('hepa-sidebar-scroll');
        if (el) el.scrollTop = Number(saved);
    }
});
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
                                    <div class="flex aspect-square size-8 items-center justify-center rounded-lg bg-emerald-500/10 text-emerald-600">
                                        <Shield class="size-4" />
                                    </div>
                                    <div class="grid flex-1 text-left text-sm leading-tight">
                                        <span class="truncate font-semibold">HEPA Portal</span>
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
                                        <a :href="`${prefix}/dashboard`">
                                            <span class="font-medium">HEPA Portal</span>
                                        </a>
                                    </DropdownMenuItem>
                                </DropdownMenuGroup>
                            </DropdownMenuContent>
                        </DropdownMenu>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent class="px-2 overflow-y-auto" id="hepa-sidebar-scroll">
                <SidebarGroup>
                    <SidebarGroupLabel class="text-xs font-semibold uppercase tracking-widest mt-4 mb-2">Main Navigation</SidebarGroupLabel>
                    <SidebarGroupContent>
                        <SidebarMenu>
                            <SidebarMenuItem v-for="item in navItems" :key="item.href">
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
                                    <SidebarMenuSubItem v-for="child in item.children" :key="child.href || child.label">
                                        <!-- Collapsible sub-group -->
                                        <template v-if="child.children?.length">
                                            <Collapsible
                                                :default-open="child.children.some(c => isChildActive(c.href))"
                                                class="group/sub-collapsible"
                                            >
                                                <CollapsibleTrigger as-child>
                                                    <SidebarMenuSubButton
                                                        as="div"
                                                        class="rounded-md transition-all duration-200 h-auto py-1.5 flex items-start gap-2 w-full cursor-pointer"
                                                        :class="child.children.some(c => isChildActive(c.href)) ? 'text-primary font-semibold' : ''"
                                                    >
                                                        <span class="leading-tight flex-1 min-w-0 break-words text-left mt-0.5">{{ child.label }}</span>
                                                        <div class="p-0.5 hover:bg-muted rounded-md transition-transform duration-200 flex items-center justify-center group-data-[state=open]/sub-collapsible:rotate-90">
                                                            <ChevronRight class="size-3.5" />
                                                        </div>
                                                    </SidebarMenuSubButton>
                                                </CollapsibleTrigger>
                                                <CollapsibleContent>
                                                    <div class="pl-3 mt-0.5 border-l border-border/60">
                                                        <SidebarMenuSubItem v-for="sub in child.children" :key="sub.href">
                                                            <SidebarMenuSubButton
                                                                as="a"
                                                                :href="sub.href"
                                                                :is-active="isChildActive(sub.href)"
                                                                class="rounded-md transition-all duration-200 h-auto py-1.5 flex items-start gap-2 w-full"
                                                                :class="isChildActive(sub.href) ? 'bg-primary text-primary-foreground font-semibold hover:bg-primary/90 shadow-sm' : ''"
                                                            >
                                                                <span class="leading-tight flex-1 min-w-0 break-words text-left mt-0.5 text-xs">{{ sub.label }}</span>
                                                            </SidebarMenuSubButton>
                                                        </SidebarMenuSubItem>
                                                    </div>
                                                </CollapsibleContent>
                                            </Collapsible>
                                        </template>
                                        <!-- Regular link -->
                                        <SidebarMenuSubButton
                                            v-else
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
                                        <AvatarImage src="https://api.dicebear.com/7.x/notionists/svg?seed=HEPA&backgroundColor=b6e3f4" />
                                        <AvatarFallback class="rounded-lg">HP</AvatarFallback>
                                    </Avatar>
                                    <div class="grid flex-1 text-left text-sm leading-tight ml-3">
                                        <span class="truncate font-semibold">HEPA Admin</span>
                                        <span class="truncate text-xs text-muted-foreground">Student Affairs</span>
                                    </div>
                                    <MoreHorizontal class="size-4 text-muted-foreground transition-colors" />
                                </Button>
                            </DropdownMenuTrigger>
                        </HoverCardTrigger>
                        <DropdownMenuContent class="w-64 p-2 rounded-xl" side="right" align="end">
                            <div class="flex items-center gap-3 p-2 mb-2 rounded-lg bg-muted">
                                <Avatar class="size-10 rounded-lg">
                                    <AvatarImage src="https://api.dicebear.com/7.x/notionists/svg?seed=HEPA&backgroundColor=b6e3f4" />
                                </Avatar>
                                <div class="flex flex-col">
                                    <p class="text-sm font-semibold">HEPA Admin</p>
                                    <p class="text-xs text-muted-foreground">Student Affairs Office</p>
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
                    <div class="relative hidden sm:block group">
                        <Search class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 size-4 text-muted-foreground transition-colors" />
                        <Input class="w-64 sm:w-80 pl-9 bg-muted border-none placeholder:text-muted-foreground focus-visible:ring-ring rounded-full h-9 transition-all duration-300" placeholder="Search students, hostel..." />
                        <KbdGroup class="absolute right-2 top-1/2 -translate-y-1/2">
                            <Kbd>Ctrl</Kbd><Kbd>K</Kbd>
                        </KbdGroup>
                    </div>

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
                                        <ItemTitle>New hostel booking application</ItemTitle>
                                        <ItemDescription>Ahmad Faiz has submitted a hostel booking request.</ItemDescription>
                                        <ItemDescription class="mt-2 text-[10px]">15 minutes ago</ItemDescription>
                                    </ItemContent>
                                </Item>
                                <Separator />
                                <Item as="button" class="w-full rounded-none border-0 text-left hover:bg-muted">
                                    <ItemContent>
                                        <ItemTitle>Discipline complaint filed</ItemTitle>
                                        <ItemDescription>A discipline complaint has been submitted for review.</ItemDescription>
                                        <ItemDescription class="mt-2 text-[10px]">2 hours ago</ItemDescription>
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
