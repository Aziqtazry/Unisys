<script setup lang="ts">
import {
    Bell,
    BriefcaseBusiness,
    Building2,
    CalendarCheck,
    ChartNoAxesColumn,
    ClipboardList,
    Clock3,
    GraduationCap,
    Hospital,
    LayoutDashboard,
    ListChecks,
    MoreHorizontal,
    Search,
    Settings,
    ShieldCheck,
    Tags,
    UploadCloud,
    UsersRound,
    WalletCards,
    ChevronRight,
    ChevronDown,
    LogOut,
} from '@lucide/vue';
import type { Component } from 'vue';
import { computed, onMounted } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { Avatar, AvatarFallback, AvatarImage } from '@/Shared/Components/ui/avatar';
import { Badge } from '@/Shared/Components/ui/badge';
import {
    Breadcrumb,
    BreadcrumbItem,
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

defineProps<{ title?: string }>();

type RoleMode = 'employee' | 'supervisor' | 'hr' | 'admin';

type NavItem = {
    label: string;
    href: string;
    icon: Component;
    badge?: string;
    children?: NavItem[];
};

type NavGroup = { label: string; items: NavItem[]; roles?: RoleMode[] };

const roleModes: { key: RoleMode; label: string; helper: string }[] = [
    { key: 'employee', label: 'Employee', helper: 'Workspace only' },
    { key: 'supervisor', label: 'Supervisor/HOD', helper: 'Workspace + approvals' },
    { key: 'hr', label: 'HR Officer', helper: 'Full HR operations' },
    { key: 'admin', label: 'Admin', helper: 'System & role management' },
];

// Real authenticated user from Inertia shared props
const page = usePage();
const authUser = computed(() => (page.props.auth as any)?.user);

// Map spatie role name -> layout RoleMode
const roleNameToMode: Record<string, RoleMode> = {
    'Employee': 'employee',
    'Supervisor/HOD': 'supervisor',
    'HR Officer': 'hr',
    'Superadmin': 'admin',
};

const actualRole: RoleMode = (() => {
    const roleName: string | undefined = authUser.value?.roles?.[0]?.name;
    return (roleName && roleNameToMode[roleName]) || 'employee';
})();

// Preview override: only HR/Admin may use ?role= to preview other views
const currentRole: RoleMode = (() => {
    if (typeof window === 'undefined') return actualRole;
    const canPreview = actualRole === 'hr' || actualRole === 'admin';
    if (!canPreview) return actualRole;
    const role = new URLSearchParams(window.location.search).get('role');
    return role === 'employee' || role === 'supervisor' || role === 'hr' || role === 'admin' ? role : actualRole;
})();

const mockUserByRole = {
    employee: { name: 'Nur Aisyah', role: 'Employee', initials: 'NA' },
    supervisor: { name: 'Aiman Hakim', role: 'Supervisor/HOD', initials: 'AH' },
    hr: { name: 'Hana Abdullah', role: 'HR Officer', initials: 'HA' },
    admin: { name: 'System Admin', role: 'Administrator', initials: 'SA' },
};

// When previewing another role, show that role's mock persona; otherwise the real user
const currentUser = (() => {
    if (currentRole !== actualRole) return mockUserByRole[currentRole];
    const name: string = authUser.value?.name ?? 'User';
    const roleLabel = roleModes.find(r => r.key === actualRole)?.label ?? 'Staff';
    const initials = name.split(' ').map((w: string) => w[0]).slice(0, 2).join('').toUpperCase();
    return { name, role: roleLabel, initials };
})();

const withRole = (href: string, role: RoleMode = currentRole) => {
    if (role === 'hr') return href;
    const separator = href.includes('?') ? '&' : '?';
    return `${href}${separator}role=${role}`;
};

const allNavGroups: NavGroup[] = [
    {
        label: 'Workspace',
        roles: ['employee', 'supervisor', 'hr', 'admin'],
        items: [
            { label: 'Dashboard', href: '/hrms/dashboard', icon: LayoutDashboard },
            { label: 'My Attendance', href: '/hrms/attendance', icon: Clock3 },
            { label: 'My Leave', href: '/hrms/leave', icon: CalendarCheck },
            { label: 'My Overtime', href: '/hrms/overtime', icon: Clock3 },
            { label: 'My Medical Claims', href: '/hrms/medical-claims', icon: WalletCards },
            { label: 'My Training', href: '/hrms/training', icon: GraduationCap },
            { label: 'My KPI', href: '/hrms/kpi', icon: ListChecks },
            { label: 'My Payslips', href: '/hrms/payslips', icon: WalletCards },
        ],
    },
    {
        label: 'Applications',
        roles: ['hr', 'admin'],
        items: [
            { label: 'Leave Applications', href: '/hrms/applications/leave', icon: CalendarCheck, badge: '3' },
            { label: 'Overtime Applications', href: '/hrms/applications/overtime', icon: Clock3, badge: '3' },
            { label: 'Medical Claims', href: '/hrms/applications/medical-claims', icon: WalletCards, badge: '4' },
            { label: 'Training Applications', href: '/hrms/applications/training', icon: GraduationCap, badge: '4' },
            { label: 'Approval Queue', href: '/hrms/approvals', icon: ShieldCheck, badge: '14' },
        ],
    },
    {
        label: 'Team',
        roles: ['supervisor'],
        items: [
            { label: 'Team Attendance', href: '/hrms/team/attendance', icon: Clock3 },
            { label: 'Approval Queue', href: '/hrms/approvals', icon: ShieldCheck, badge: '4' },
        ],
    },
    {
        label: 'People',
        roles: ['hr', 'admin'],
        items: [
            { label: 'Employees', href: '/hrms/employees', icon: UsersRound },
            { label: 'Payslip Uploads', href: '/hrms/payslip-uploads', icon: UploadCloud },
            { label: 'Departments & Positions', href: '/hrms/organization', icon: Building2 },
            { label: 'Portal Access', href: '/hrms/portal-access', icon: ShieldCheck },
        ],
    },
    {
        label: 'Management',
        roles: ['hr', 'admin'],
        items: [
            { label: 'Reports', href: '/hrms/reports', icon: ChartNoAxesColumn },
            { label: 'Audit Trail', href: '/hrms/audit-trail', icon: ClipboardList },
            {
                label: 'Settings',
                href: '/hrms/settings',
                icon: Settings,
                children: [
                    { label: 'Organization', href: '/hrms/settings/organization', icon: Building2 },
                    { label: 'Leave', href: '/hrms/settings/leave', icon: CalendarCheck },
                    { label: 'Benefits', href: '/hrms/settings/benefits', icon: Hospital },
                    { label: 'Overtime & Training', href: '/hrms/settings/overtime-training', icon: Clock3 },
                    { label: 'Calendar & Providers', href: '/hrms/settings/calendar', icon: CalendarCheck },
                    { label: 'KPI Settings', href: '/hrms/settings/kpi', icon: ListChecks },
                    { label: 'Attendance Settings', href: '/hrms/settings/attendance', icon: Clock3 },
                    { label: 'System', href: '/hrms/settings/system', icon: Settings },
                ],
            },
        ],
    },
    {
        label: 'Administration',
        roles: ['admin'],
        items: [
            { label: 'Roles & Permissions', href: '/hrms/roles-permissions', icon: ShieldCheck },
            { label: 'User Accounts', href: '/hrms/users', icon: UsersRound },
        ],
    },
];

const navGroups = allNavGroups.filter((group) => !group.roles || group.roles.includes(currentRole));

const currentPath = computed(() => (typeof window === 'undefined' ? '/hrms/dashboard' : window.location.pathname));

const isItemActive = (item: NavItem) => {
    if (item.href === '/hrms/dashboard') return currentPath.value === item.href;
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
    // Save on click of any sidebar link (Inertia intercepts <a> clicks)
    document.addEventListener('click', (e) => {
        const link = (e.target as HTMLElement).closest('a[href*="/hrms/"]');
        if (link) {
            const el = document.getElementById('hrms-sidebar-scroll');
            if (el) sessionStorage.setItem('hrms-sidebar-scroll', String(el.scrollTop));
        }
    }, true);
}

onMounted(() => {
    const saved = sessionStorage.getItem('hrms-sidebar-scroll');
    if (saved) {
        const el = document.getElementById('hrms-sidebar-scroll');
        if (el) el.scrollTop = Number(saved);
    }
});

const notifications = [
    { title: 'Leave application pending', detail: 'Aiman Hakim has not reviewed your annual leave request.', time: '10 min ago', tone: 'bg-amber-500' },
    { title: 'Medical claim needs document', detail: 'Upload the official receipt for KPJ Specialist claim.', time: '1 hour ago', tone: 'bg-rose-500' },
    { title: 'Payroll cutoff reminder', detail: 'Overtime and medical claim documents are due Friday 5:00 PM.', time: 'Today', tone: 'bg-blue-500' },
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
                                    <div class="flex aspect-square size-8 items-center justify-center rounded-lg bg-blue-500/10 text-blue-600">
                                        <BriefcaseBusiness class="size-4" />
                                    </div>
                                    <div class="grid flex-1 text-left text-sm leading-tight">
                                        <span class="truncate font-semibold">HRMS Portal</span>
                                        <span class="truncate text-xs text-muted-foreground">Human Resources</span>
                                    </div>
                                    <MoreHorizontal class="ml-auto text-muted-foreground" />
                                </SidebarMenuButton>
                            </DropdownMenuTrigger>
                            <DropdownMenuContent class="w-56" align="start" side="right">
                                <DropdownMenuLabel class="text-xs uppercase tracking-wider text-muted-foreground">Portals</DropdownMenuLabel>
                                <DropdownMenuSeparator />
                                <DropdownMenuGroup>
                                    <DropdownMenuItem as-child class="cursor-pointer">
                                        <a href="/hrms/dashboard">
                                            <span class="font-medium">HRMS Portal</span>
                                        </a>
                                    </DropdownMenuItem>
                                </DropdownMenuGroup>
                            </DropdownMenuContent>
                        </DropdownMenu>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent class="px-2 overflow-y-auto" id="hrms-sidebar-scroll">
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
                                                    :href="withRole(child.href)"
                                                    :is-active="isChildActive(child.href)"
                                                    class="rounded-md transition-all duration-200 h-auto py-1.5 flex items-start gap-2 w-full"
                                                    :class="isChildActive(child.href) ? 'bg-primary text-primary-foreground font-semibold hover:bg-primary/90 shadow-sm' : ''"
                                                >
                                                    <component :is="child.icon" class="size-3.5 shrink-0 mt-0.5" />
                                                    <span class="leading-tight flex-1 min-w-0 break-words text-left mt-0.5">{{ child.label }}</span>
                                                </SidebarMenuSubButton>
                                            </SidebarMenuSubItem>
                                        </SidebarMenuSub>
                                    </CollapsibleContent>
                                </Collapsible>
                                <!-- Regular nav item (no children) -->
                                <SidebarMenuButton
                                    v-else
                                    as="a"
                                    :href="withRole(item.href)"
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
                                        <AvatarImage :src="`https://api.dicebear.com/7.x/notionists/svg?seed=${currentUser.initials}&backgroundColor=b6e3f4`" />
                                        <AvatarFallback class="rounded-lg">{{ currentUser.initials }}</AvatarFallback>
                                    </Avatar>
                                    <div class="grid flex-1 text-left text-sm leading-tight ml-3">
                                        <span class="truncate font-semibold">{{ currentUser.name }}</span>
                                        <span class="truncate text-xs text-muted-foreground">{{ currentUser.role }}</span>
                                    </div>
                                    <MoreHorizontal class="size-4 text-muted-foreground transition-colors" />
                                </Button>
                            </DropdownMenuTrigger>
                        </HoverCardTrigger>
                        <DropdownMenuContent class="w-64 p-2 rounded-xl" side="right" align="end">
                            <div class="flex items-center gap-3 p-2 mb-2 rounded-lg bg-muted">
                                <Avatar class="size-10 rounded-lg">
                                    <AvatarImage :src="`https://api.dicebear.com/7.x/notionists/svg?seed=${currentUser.initials}&backgroundColor=b6e3f4`" />
                                </Avatar>
                                <div class="flex flex-col">
                                    <p class="text-sm font-semibold">{{ currentUser.name }}</p>
                                    <p class="text-xs text-muted-foreground">{{ currentUser.role }}</p>
                                </div>
                            </div>
                            <DropdownMenuSeparator />
                            <DropdownMenuItem class="cursor-pointer rounded-md" @click="router.visit('/hrms/profile')">
                                <UsersRound class="mr-2 size-4 text-muted-foreground" /> Profile
                            </DropdownMenuItem>
                            <DropdownMenuItem class="cursor-pointer rounded-md" @click="router.visit('/portal')">
                                <LayoutDashboard class="mr-2 size-4 text-muted-foreground" /> Switch Portal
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
                    <!-- Role Switcher -->
                    <DropdownMenu>
                        <DropdownMenuTrigger as-child>
                            <Button variant="ghost" class="hidden md:flex items-center gap-2 h-9 px-3 rounded-lg">
                                <div class="flex items-center justify-center rounded-md bg-muted p-1">
                                    <ShieldCheck class="size-3.5 text-muted-foreground" />
                                </div>
                                <div class="text-left">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-muted-foreground leading-none">View as</p>
                                    <p class="text-xs font-semibold leading-tight">{{ roleModes.find((role) => role.key === currentRole)?.label }}</p>
                                </div>
                                <ChevronDown class="size-3.5 text-muted-foreground" />
                            </Button>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent align="end" class="w-56">
                            <DropdownMenuLabel class="text-xs uppercase tracking-wider text-muted-foreground">Prototype Role</DropdownMenuLabel>
                            <DropdownMenuSeparator />
                            <DropdownMenuItem
                                v-for="role in roleModes"
                                :key="role.key"
                                as-child
                                class="cursor-pointer rounded-md"
                            >
                                <a :href="withRole('/hrms/dashboard', role.key)" :class="currentRole === role.key ? 'bg-muted font-medium' : ''">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-semibold">{{ role.label }}</span>
                                        <span class="text-xs text-muted-foreground">{{ role.helper }}</span>
                                    </div>
                                </a>
                            </DropdownMenuItem>
                        </DropdownMenuContent>
                    </DropdownMenu>

                    <!-- Search -->
                    <div class="relative hidden sm:block group">
                        <Search class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 size-4 text-muted-foreground transition-colors" />
                        <Input class="w-64 sm:w-80 pl-9 bg-muted border-none placeholder:text-muted-foreground focus-visible:ring-ring rounded-full h-9 transition-all duration-300" placeholder="Search employees, leave..." />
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
                                <Badge variant="secondary" class="text-xs">{{ notifications.length }} New</Badge>
                            </div>
                            <ScrollArea class="max-h-[300px]">
                                <Item
                                    v-for="notification in notifications"
                                    :key="notification.title"
                                    as="button"
                                    class="relative w-full rounded-none border-0 text-left hover:bg-muted"
                                >
                                    <ItemMedia class="absolute left-0 top-1/2 h-8 w-1 -translate-y-1/2 rounded-r-full" :class="notification.tone" />
                                    <ItemContent class="pl-2">
                                        <ItemTitle class="text-sm">{{ notification.title }}</ItemTitle>
                                        <ItemDescription class="mt-0.5 text-xs">{{ notification.detail }}</ItemDescription>
                                        <ItemDescription class="mt-1.5 text-[10px]">{{ notification.time }}</ItemDescription>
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
