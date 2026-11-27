<script setup lang="ts">
import HRMSLayout from '../Layouts/HRMSLayout.vue';
import ModuleCard from '../Components/ModuleCard.vue';
import PageHeader from '../Components/PageHeader.vue';
import StatCard from '../Components/StatCard.vue';
import StatusPill from '../Components/StatusPill.vue';

type RoleMode = 'employee' | 'supervisor' | 'hr';

const currentRole: RoleMode = (() => {
    if (typeof window === 'undefined') return 'hr';

    const role = new URLSearchParams(window.location.search).get('role');

    return role === 'employee' || role === 'supervisor' || role === 'hr' ? role : 'hr';
})();

const withRole = (href: string) => {
    if (currentRole === 'hr') return href;

    return `${href}${href.includes('?') ? '&' : '?'}role=${currentRole}`;
};

const dashboardCopy = {
    employee: {
        eyebrow: 'Welcome back, Nur',
        description: 'Employee workspace view. Only personal self-service functions are visible.',
    },
    supervisor: {
        eyebrow: 'Welcome back, Aiman',
        description: 'Supervisor workspace view. Personal self-service functions stay visible, with team approvals added.',
    },
    hr: {
        eyebrow: 'Welcome back, Hana',
        description: 'HR Officer dashboard. Workspace cards are Hana\'s own employee self-service actions; HR-only cards are for reviewing and managing staff records and applications.',
    },
};

const statsByRole = {
    employee: [
        { label: 'Annual Leave', value: '12.5', helper: 'days available', tone: 'blue' as const },
        { label: 'Pending Requests', value: '2', helper: 'leave and medical claim', tone: 'amber' as const },
        { label: 'KPI Completion', value: '75%', helper: 'current review form', tone: 'emerald' as const },
        { label: 'Latest Payslip', value: 'May', helper: 'available to download', tone: 'rose' as const },
    ],
    supervisor: [
        { label: 'Team Pending', value: '4', helper: 'waiting for your decision', tone: 'amber' as const },
        { label: 'My Annual Leave', value: '10.5', helper: 'days available', tone: 'blue' as const },
        { label: 'Team On Leave', value: '3', helper: 'today', tone: 'emerald' as const },
        { label: 'Team KPI', value: '6', helper: 'pending team responses', tone: 'rose' as const },
    ],
    hr: [
        { label: 'Active Staff', value: '248', helper: 'Across 7 departments', tone: 'blue' as const },
        { label: 'Pending Approvals', value: '18', helper: 'Leave, overtime, medical claims', tone: 'amber' as const },
        { label: 'On Leave Today', value: '9', helper: '3 departments affected', tone: 'emerald' as const },
        { label: 'KPI Responses', value: '73%', helper: 'Current cycle completion', tone: 'rose' as const },
    ],
};

const tasksByRole = {
    employee: [
        { name: 'Annual Leave', person: 'Your request', date: '10–12 Jun 2026', status: 'Pending', tone: 'yellow' as const },
        { name: 'Medical Claim', person: 'Your claim', date: '04 Jun 2026', status: 'Document needed', tone: 'red' as const },
        { name: 'KPI Self Review', person: 'Academic Staff KPI', date: 'Due 30 Jun 2026', status: 'Draft', tone: 'blue' as const },
    ],
    supervisor: [
        { name: 'Annual Leave', person: 'Nur Aisyah', date: '10–12 Jun 2026', status: 'Pending', tone: 'yellow' as const },
        { name: 'Overtime', person: 'Siti Mariam', date: '14 Jun 2026', status: 'Ready', tone: 'blue' as const },
        { name: 'Team KPI', person: '6 staff responses', date: 'Due 30 Jun 2026', status: 'Review', tone: 'yellow' as const },
    ],
    hr: [
        { name: 'Annual Leave', person: 'Nur Aisyah', date: '10–12 Jun 2026', status: 'Pending', tone: 'yellow' as const },
        { name: 'Medical Leave', person: 'Daniel Tan', date: '13 Jun 2026', status: 'Document needed', tone: 'red' as const },
        { name: 'KPI Cycle', person: 'Academic Staff KPI', date: 'Due 30 Jun 2026', status: 'Open', tone: 'blue' as const },
    ],
};

const announcements = [
    {
        title: 'HR town hall this Friday',
        message: 'All employees are invited to the HR town hall at 10:00 AM in the main auditorium. Remote staff can join through Teams.',
        date: '11 Jun 2026',
        status: 'Published',
        tone: 'blue' as const,
    },
    {
        title: 'Payroll cutoff reminder',
        message: 'Submit overtime and medical claim documents before Friday 5:00 PM so HR can include them in this month\'s payroll cycle.',
        date: '12 Jun 2026',
        status: 'Reminder',
        tone: 'yellow' as const,
    },
];

const allModules = [
    { title: 'My Leave', href: '/hrms/leave', description: 'Employee self-service area to apply leave, check balances, and follow your own application status.', status: 'Workspace', roles: ['employee', 'supervisor', 'hr'] },
    { title: 'My Overtime', href: '/hrms/overtime', description: 'Submit personal overtime requests with time-based forms and visible status history.', status: 'Workspace', roles: ['employee', 'supervisor', 'hr'] },
    { title: 'My Medical Claims', href: '/hrms/medical-claims', description: 'Submit personal medical claims with clinic receipts and track HR verification or payment progress.', status: 'Workspace', roles: ['employee', 'supervisor', 'hr'] },
    { title: 'My KPI', href: '/hrms/kpi', description: 'Answer the KPI form assigned to your staff category and follow completion status before the cycle closes.', status: 'Workspace', roles: ['employee', 'supervisor', 'hr'] },
    { title: 'My Payslips', href: '/hrms/payslips', description: 'View and download monthly payslips from the employee self-service workspace.', status: 'Workspace', roles: ['employee', 'supervisor', 'hr'] },
    { title: 'Approval Queue', href: '/hrms/approvals', description: 'Review team applications routed to you as supervisor or HOD.', status: 'Supervisor', roles: ['supervisor', 'hr'] },
    { title: 'Employees', href: '/hrms/employees', description: 'HR-only area to view all employees, edit employee accounts, assign roles, and maintain employment details.', status: 'HR Only', roles: ['hr'] },
    { title: 'Payslip Uploads', href: '/hrms/payslip-uploads', description: 'HR-only area to upload monthly payslips for all employees and review matching issues.', status: 'HR Only', roles: ['hr'] },
    { title: 'Reports', href: '/hrms/reports', description: 'Staff list, leave balance, application history, overtime, medical claims, and HR audit reports.', status: 'HR Only', roles: ['hr'] },
];

const modules = allModules
    .filter((module) => module.roles.includes(currentRole))
    .map(({ roles, ...module }) => ({ ...module, href: withRole(module.href) }));

const dashboard = dashboardCopy[currentRole];
const stats = statsByRole[currentRole];
const tasks = tasksByRole[currentRole];
</script>

<template>
    <HRMSLayout title="HRMS Dashboard">
        <PageHeader :eyebrow="dashboard.eyebrow" title="HRMS Dashboard" :description="dashboard.description" primary-action="Apply Leave" />

        <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <StatCard v-for="stat in stats" :key="stat.label" v-bind="stat" />
        </section>

        <section class="mt-6 rounded-2xl border border-blue-100 bg-blue-50/70 p-6 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wide text-blue-700">Announcements</p>
                    <h2 class="mt-1 text-lg font-bold text-slate-950">Latest HR announcements</h2>
                </div>
                <StatusPill tone="blue">Visible to everyone</StatusPill>
            </div>

            <div class="mt-5 grid gap-4 lg:grid-cols-2">
                <article v-for="announcement in announcements" :key="announcement.title" class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="font-bold text-slate-950">{{ announcement.title }}</p>
                            <p class="mt-1 text-sm text-slate-500">{{ announcement.date }}</p>
                        </div>
                        <StatusPill :tone="announcement.tone">{{ announcement.status }}</StatusPill>
                    </div>
                    <p class="mt-3 text-sm leading-6 text-slate-600">{{ announcement.message }}</p>
                </article>
            </div>
        </section>

        <section class="mt-6 grid gap-6 xl:grid-cols-[1.4fr_0.9fr]">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-slate-950">{{ currentRole === 'employee' ? 'My pending items' : 'Approval queue' }}</h2>
                        <p class="text-sm text-slate-500">{{ currentRole === 'employee' ? 'Your own requests and reminders.' : 'Requests requiring supervisor or HR action.' }}</p>
                    </div>
                    <a :href="withRole(currentRole === 'employee' ? '/hrms/leave' : '/hrms/approvals')" class="text-sm font-semibold text-blue-700 hover:text-blue-800">View all</a>
                </div>

                <div class="mt-5 divide-y divide-slate-100">
                    <div v-for="task in tasks" :key="`${task.name}-${task.person}`" class="flex items-center justify-between gap-4 py-4">
                        <div>
                            <p class="font-semibold text-slate-900">{{ task.name }}</p>
                            <p class="text-sm text-slate-500">{{ task.person }} · {{ task.date }}</p>
                        </div>
                        <StatusPill :tone="task.tone">{{ task.status }}</StatusPill>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-slate-950">Today at a glance</h2>
                <div class="mt-5 space-y-4">
                    <div class="flex items-center justify-between rounded-xl bg-slate-50 p-4">
                        <div><p class="font-semibold text-slate-900">Leave coverage</p><p class="text-sm text-slate-500">No critical department shortage</p></div>
                        <StatusPill tone="green">Good</StatusPill>
                    </div>
                    <div class="flex items-center justify-between rounded-xl bg-slate-50 p-4">
                        <div><p class="font-semibold text-slate-900">{{ currentRole === 'employee' ? 'Profile reminder' : 'New staff onboarding' }}</p><p class="text-sm text-slate-500">{{ currentRole === 'employee' ? 'Emergency contact not updated this year' : '2 profiles need document checks' }}</p></div>
                        <StatusPill tone="yellow">Action</StatusPill>
                    </div>
                    <div class="flex items-center justify-between rounded-xl bg-slate-50 p-4">
                        <div><p class="font-semibold text-slate-900">Payroll cutoff</p><p class="text-sm text-slate-500">Claims verification due Friday</p></div>
                        <StatusPill tone="blue">Reminder</StatusPill>
                    </div>
                </div>
            </div>
        </section>

        <section class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <ModuleCard v-for="module in modules" :key="module.href" v-bind="module" />
        </section>
    </HRMSLayout>
</template>
