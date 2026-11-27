<script setup lang="ts">
import {
    Bell,
    BookOpenCheck,
    BriefcaseBusiness,
    CalendarDays,
    ClipboardList,
    GraduationCap,
    Home,
    Landmark,
    LifeBuoy,
    LogOut,
    MoreHorizontal,
    Search,
    Settings,
    Sparkles,
    Trophy,
    UserRound,
    UsersRound,
    ChevronRight,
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
    children?: { label: string; href: string; badge?: string }[];
};

const prefix = '/eacademic/student';

const navItems: NavItem[] = [
    { label: 'Dashboard', href: `${prefix}/dashboard`, icon: Home },
    { label: 'Student Info', href: `${prefix}/student-info`, icon: UserRound },
    {
        label: 'Registration',
        href: `${prefix}/registration`,
        icon: BriefcaseBusiness,
        children: [
            { label: 'Registration Info', href: `${prefix}/registration/info` },
            { label: 'Course Registration', href: `${prefix}/registration/course`, badge: 'Open' },
            { label: 'Registered Course & Timetable', href: `${prefix}/registration/timetable` },
            { label: 'Credit Exemption', href: `${prefix}/registration/credit-exemption` },
            { label: 'Programme Change', href: `${prefix}/registration/programme-change` },
            { label: 'Withdraw', href: `${prefix}/registration/withdraw` },
        ],
    },

    {
        label: 'Examination',
        href: `${prefix}/examination`,
        icon: ClipboardList,
        badge: 'Soon',
        children: [
            { label: 'Result', href: `${prefix}/examination/result` },
            { label: 'Examination Slip', href: `${prefix}/examination/final` },
            { label: 'Performance', href: `${prefix}/examination/performance` },
        ],
    },
    {
        label: 'Graduation',
        href: `${prefix}/graduation`,
        icon: GraduationCap,
        children: [{ label: 'Graduation Audit', href: `${prefix}/graduation/audit` }],
    },
    {
        label: 'Student Account',
        href: `${prefix}/account`,
        icon: Landmark,
        children: [
            { label: 'Financial Statement', href: `${prefix}/account/financial-statement` },
            { label: 'Payables', href: `${prefix}/account/payables` },
        ],
    },
    { label: 'Activity', href: `${prefix}/activity`, icon: Trophy },
    {
        label: 'Discipline',
        href: `${prefix}/discipline`,
        icon: UsersRound,
        children: [
            { label: 'Discipline', href: `${prefix}/discipline` },
            { label: 'Complaint', href: `${prefix}/discipline/complaint` },
        ],
    },
    {
        label: 'Hostel',
        href: `${prefix}/hostel`,
        icon: Landmark,
        children: [
            { label: 'Booking', href: `${prefix}/hostel/booking` },
            { label: 'Check In/Check Out', href: `${prefix}/hostel/check-in-out` },
            { label: 'Change', href: `${prefix}/hostel/change` },
            { label: 'Damage Complaint', href: `${prefix}/hostel/damage-complaint` },
        ],
    },
    { label: 'Counseling', href: `${prefix}/counseling`, icon: LifeBuoy },
];

const currentPath = computed(() => (typeof window === 'undefined' ? `${prefix}/dashboard` : window.location.pathname));
const isItemActive = (item: NavItem) => currentPath.value === item.href || currentPath.value.startsWith(`${item.href}/`);
const isChildActive = (href: string) => currentPath.value === href;

const activeParent = computed(() => {
    return navItems.find(item => item.children?.some(child => isChildActive(child.href)));
});

const expandedMenus = ref<Record<string, boolean>>(
    navItems.reduce((acc, item) => {
        if (item.children) {
            acc[item.href] = isItemActive(item) || item.children.some(child => isChildActive(child.href));
        }
        return acc;
    }, {} as Record<string, boolean>)
);

const toggleMenu = (e: Event, href: string) => {
    e.preventDefault();
    expandedMenus.value[href] = !expandedMenus.value[href];
};

const navigate = (href: string) => {
    router.visit(href);
};

// Preserve sidebar scroll position across page navigations
if (typeof window !== 'undefined') {
    document.addEventListener('click', (e) => {
        const link = (e.target as HTMLElement).closest('a[href*="/eacademic/student"]');
        if (link) {
            const el = document.getElementById('student-sidebar-scroll');
            if (el) sessionStorage.setItem('student-sidebar-scroll', String(el.scrollTop));
        }
    }, true);
}

onMounted(() => {
    const saved = sessionStorage.getItem('student-sidebar-scroll');
    if (saved) {
        const el = document.getElementById('student-sidebar-scroll');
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
                                    <div class="flex aspect-square size-8 items-center justify-center rounded-lg bg-amber-500/10 text-amber-600">
                                        <UserRound class="size-4" />
                                    </div>
                                    <div class="grid flex-1 text-left text-sm leading-tight">
                                        <span class="truncate font-semibold">Student Portal</span>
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
                                            <span class="font-medium">Student Portal</span>
                                        </a>
                                    </DropdownMenuItem>
                                </DropdownMenuGroup>
                            </DropdownMenuContent>
                        </DropdownMenu>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent class="px-2 overflow-y-auto" id="student-sidebar-scroll">
                <SidebarGroup>
                    <SidebarGroupLabel class="text-xs font-semibold uppercase tracking-widest mt-4 mb-2">Main Navigation</SidebarGroupLabel>
                    <SidebarGroupContent>
                        <SidebarMenu>
                            <SidebarMenuItem v-for="item in navItems" :key="item.href">
                                <SidebarMenuButton 
                                    as="div" 
                                    @click="item.children?.length ? toggleMenu($event, item.href) : navigate(item.href)" 
                                    :is-active="isItemActive(item)" 
                                    :tooltip="item.label"
                                    class="rounded-lg transition-all duration-200 cursor-pointer"
                                    :class="isItemActive(item) ? 'bg-primary text-primary-foreground font-semibold hover:bg-primary/90 shadow-sm' : ''"
                                >
                                    <component :is="item.icon" />
                                    <span class="font-medium">{{ item.label }}</span>
                                    <Badge v-if="item.badge" variant="secondary" :class="item.children?.length ? 'ml-auto mr-2' : 'ml-auto'" class="h-5 px-1.5 text-[10px]">
                                        {{ item.badge }}
                                    </Badge>
                                    <div 
                                        v-if="item.children?.length" 
                                        class="p-0.5 hover:bg-muted rounded-md transition-transform duration-200 flex items-center justify-center"
                                        :class="[expandedMenus[item.href] ? 'rotate-90' : '', !item.badge ? 'ml-auto' : '']"
                                    >
                                        <ChevronRight class="size-4" />
                                    </div>
                                </SidebarMenuButton>

                                <SidebarMenuSub v-show="item.children?.length && expandedMenus[item.href]" class="pl-4 mt-1 border-l">

                                    <SidebarMenuSubItem v-for="child in item.children" :key="child.href">
                                        <SidebarMenuSubButton 
                                            as="a" 
                                            :href="child.href" 
                                            :is-active="isChildActive(child.href)"
                                            class="rounded-md transition-all duration-200 h-auto py-1.5 flex items-start gap-2 w-full"
                                            :class="isChildActive(child.href) ? 'bg-primary text-primary-foreground font-semibold hover:bg-primary/90 shadow-sm' : ''"
                                        >
                                            <span class="leading-tight flex-1 min-w-0 break-words text-left mt-0.5">{{ child.label }}</span>
                                            <Badge v-if="child.badge" variant="outline" class="h-5 px-1.5 text-[10px] shrink-0 whitespace-nowrap">
                                                {{ child.badge }}
                                            </Badge>
                                        </SidebarMenuSubButton>
                                    </SidebarMenuSubItem>
                                </SidebarMenuSub>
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
                                        <AvatarImage src="https://api.dicebear.com/7.x/notionists/svg?seed=Amir&backgroundColor=b6e3f4" />
                                        <AvatarFallback class="rounded-lg">AH</AvatarFallback>
                                    </Avatar>
                                    <div class="grid flex-1 text-left text-sm leading-tight ml-3">
                                        <span class="truncate font-semibold">Amir Hakimi</span>
                                        <span class="truncate text-xs text-muted-foreground">DCS09270001</span>
                                    </div>
                                    <MoreHorizontal class="size-4 text-muted-foreground transition-colors" />
                                </Button>
                            </DropdownMenuTrigger>
                        </HoverCardTrigger>
                        <DropdownMenuContent class="w-64 p-2 rounded-xl" side="right" align="end">
                            <div class="flex items-center gap-3 p-2 mb-2 rounded-lg bg-muted">
                                <Avatar class="size-10 rounded-lg">
                                    <AvatarImage src="https://api.dicebear.com/7.x/notionists/svg?seed=Amir&backgroundColor=b6e3f4" />
                                </Avatar>
                                <div class="flex flex-col">
                                    <p class="text-sm font-semibold">Amir Hakimi</p>
                                    <p class="text-xs text-muted-foreground">Computer Science</p>
                                </div>
                            </div>
                            <DropdownMenuSeparator />
                            <DropdownMenuItem class="cursor-pointer rounded-md">
                                <UserRound class="mr-2 size-4 text-muted-foreground" /> Profile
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
                        <Input class="w-64 sm:w-80 pl-9 bg-muted border-none placeholder:text-muted-foreground focus-visible:ring-ring rounded-full h-9 transition-all duration-300" placeholder="Search courses, services..." />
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
                                <Badge variant="secondary" class="text-xs">2 New</Badge>
                            </div>
                            <ScrollArea class="max-h-[300px]">
                                <Item as="button" class="relative w-full rounded-none border-0 text-left hover:bg-muted">
                                    <ItemMedia class="absolute left-0 top-1/2 h-8 w-1 -translate-y-1/2 rounded-r-full bg-primary" />
                                    <ItemContent class="pl-2">
                                        <ItemTitle>Course registration closes soon</ItemTitle>
                                        <ItemDescription>Make sure to confirm your subjects before Friday.</ItemDescription>
                                        <ItemDescription class="mt-2 text-[10px]">2 hours ago</ItemDescription>
                                    </ItemContent>
                                </Item>
                                <Separator />
                                <Item as="button" class="w-full rounded-none border-0 text-left hover:bg-muted">
                                    <ItemContent>
                                        <ItemTitle>Outstanding Balance</ItemTitle>
                                        <ItemDescription>You have a pending fee of RM 320.00.</ItemDescription>
                                        <ItemDescription class="mt-2 text-[10px]">1 day ago</ItemDescription>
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
