<script setup lang="ts">
import HRMSLayout from '../../../Layouts/HRMSLayout.vue';
import { ref, computed } from 'vue';
import { Plus, Eye, Search, CheckCircle2, XCircle, Calendar, Paperclip, User, Building2, Briefcase, Download } from '@lucide/vue';
import AppDataCard from '@/Shared/Components/AppDataCard.vue';
import { Avatar, AvatarFallback } from '@/Shared/Components/ui/avatar';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';
import { Label } from '@/Shared/Components/ui/label';
import { Badge } from '@/Shared/Components/ui/badge';
import { Separator } from '@/Shared/Components/ui/separator';
import { Textarea } from '@/Shared/Components/ui/textarea';
import {
    Table, TableBody, TableCell, TableHead, TableHeader, TableRow,
} from '@/Shared/Components/ui/table';
import {
    Select, SelectContent, SelectItem, SelectTrigger, SelectValue,
} from '@/Shared/Components/ui/select';
import {
    Sheet, SheetContent, SheetDescription, SheetHeader, SheetTitle,
} from '@/Shared/Components/ui/sheet';

type LeaveDay = {
    date: string;
    slot: 'Full Day' | 'Morning' | 'Afternoon';
    count: number;
    decision: 'pending' | 'approved' | 'rejected';
};

type ApprovalStep = {
    stage: string;
    approver: string;
    status: 'Approved' | 'Pending' | 'Rejected' | 'Waiting';
    date: string | null;
    remark: string | null;
};

type LeaveApp = {
    id: number;
    reference: string;
    applicant: string;
    initials: string;
    staffNo: string;
    position: string;
    department: string;
    leaveType: string;
    dateFrom: string;
    dateTo: string;
    days: number;
    reason: string;
    attachment: string | null;
    submittedAt: string;
    balanceBefore: number;
    balanceAfter: number;
    status: 'Pending' | 'Approved' | 'Rejected' | 'Review';
    dayDetails: LeaveDay[];
    approvalTrail: ApprovalStep[];
};

const applications = ref<LeaveApp[]>([
    {
        id: 1, reference: 'LV-2026-0042', applicant: 'Nur Aisyah binti Hassan', initials: 'NA', staffNo: 'AC-0152', position: 'Senior Executive', department: 'Finance',
        leaveType: 'Annual Leave', dateFrom: '2026-06-10', dateTo: '2026-06-12', days: 3,
        reason: 'Family matters — attending to personal affairs in hometown.',
        attachment: null, submittedAt: '2026-06-03', balanceBefore: 12.5, balanceAfter: 9.5,
        status: 'Pending',
        dayDetails: [
            { date: '2026-06-10', slot: 'Full Day', count: 1, decision: 'pending' },
            { date: '2026-06-11', slot: 'Full Day', count: 1, decision: 'pending' },
            { date: '2026-06-12', slot: 'Full Day', count: 1, decision: 'pending' },
        ],
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Aiman Hakim', status: 'Approved', date: '2026-06-04', remark: 'Approved, coverage arranged.' },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Pending', date: null, remark: null },
        ],
    },
    {
        id: 2, reference: 'LV-2026-0045', applicant: 'Daniel bin Tan', initials: 'DT', staffNo: 'AC-0119', position: 'Executive', department: 'Student Affairs',
        leaveType: 'Medical Leave', dateFrom: '2026-06-13', dateTo: '2026-06-13', days: 1,
        reason: 'Outpatient procedure at KPJ Specialist — medical certificate attached.',
        attachment: 'MC-KPJ-20260613.pdf', submittedAt: '2026-06-12', balanceBefore: 13, balanceAfter: 12,
        status: 'Review',
        dayDetails: [
            { date: '2026-06-13', slot: 'Full Day', count: 1, decision: 'pending' },
        ],
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Sarah Lim', status: 'Approved', date: '2026-06-12', remark: null },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Pending', date: null, remark: null },
        ],
    },
    {
        id: 3, reference: 'LV-2026-0038', applicant: 'Melissa Wong Li Mei', initials: 'MW', staffNo: 'AC-0098', position: 'Accountant', department: 'Finance',
        leaveType: 'Emergency Leave', dateFrom: '2026-05-22', dateTo: '2026-05-22', days: 1,
        reason: 'Father admitted to hospital — needed to accompany for surgery.',
        attachment: null, submittedAt: '2026-05-22', balanceBefore: 8, balanceAfter: 7,
        status: 'Approved',
        dayDetails: [
            { date: '2026-05-22', slot: 'Full Day', count: 1, decision: 'approved' },
        ],
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Aiman Hakim', status: 'Approved', date: '2026-05-22', remark: 'Emergency, approved retroactively.' },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Approved', date: '2026-05-23', remark: null },
        ],
    },
    {
        id: 4, reference: 'LV-2026-0035', applicant: 'Siti Mariam binti Ismail', initials: 'SM', staffNo: 'AC-0074', position: 'Administrative Assistant', department: 'Registry',
        leaveType: 'Annual Leave', dateFrom: '2026-05-18', dateTo: '2026-05-22', days: 5,
        reason: 'School holidays — spending time with children.',
        attachment: null, submittedAt: '2026-05-10', balanceBefore: 14, balanceAfter: 9,
        status: 'Approved',
        dayDetails: [
            { date: '2026-05-18', slot: 'Full Day', count: 1, decision: 'approved' },
            { date: '2026-05-19', slot: 'Full Day', count: 1, decision: 'approved' },
            { date: '2026-05-20', slot: 'Full Day', count: 1, decision: 'approved' },
            { date: '2026-05-21', slot: 'Full Day', count: 1, decision: 'approved' },
            { date: '2026-05-22', slot: 'Full Day', count: 1, decision: 'approved' },
        ],
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Rohana binti Yusof', status: 'Approved', date: '2026-05-11', remark: null },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Approved', date: '2026-05-12', remark: null },
        ],
    },
    {
        id: 5, reference: 'LV-2026-0031', applicant: 'Ravi a/l Kumar', initials: 'RK', staffNo: 'AC-0087', position: 'System Analyst', department: 'IT Services',
        leaveType: 'Medical Leave', dateFrom: '2026-05-14', dateTo: '2026-05-15', days: 2,
        reason: 'High fever and flu — advised rest by doctor.',
        attachment: 'MC-20260514.jpg', submittedAt: '2026-05-14', balanceBefore: 11, balanceAfter: 9,
        status: 'Approved',
        dayDetails: [
            { date: '2026-05-14', slot: 'Full Day', count: 1, decision: 'approved' },
            { date: '2026-05-15', slot: 'Full Day', count: 1, decision: 'approved' },
        ],
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Farid Kamil', status: 'Approved', date: '2026-05-14', remark: null },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Approved', date: '2026-05-15', remark: null },
        ],
    },
    {
        id: 6, reference: 'LV-2026-0028', applicant: 'Ahmad Faisal bin Razak', initials: 'AF', staffNo: 'AC-0201', position: 'Lecturer', department: 'Faculty of Engineering',
        leaveType: 'Paternity Leave', dateFrom: '2026-05-10', dateTo: '2026-05-12', days: 3,
        reason: 'Wife delivered baby boy on 9 May.',
        attachment: 'birth-cert.pdf', submittedAt: '2026-05-09', balanceBefore: 7, balanceAfter: 4,
        status: 'Approved',
        dayDetails: [
            { date: '2026-05-10', slot: 'Full Day', count: 1, decision: 'approved' },
            { date: '2026-05-11', slot: 'Full Day', count: 1, decision: 'approved' },
            { date: '2026-05-12', slot: 'Full Day', count: 1, decision: 'approved' },
        ],
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Prof. Dr. Halim', status: 'Approved', date: '2026-05-09', remark: 'Congratulations!' },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Approved', date: '2026-05-10', remark: null },
        ],
    },
    {
        id: 7, reference: 'LV-2026-0024', applicant: 'Chan Mei Ling', initials: 'CM', staffNo: 'AC-0063', position: 'Counselor', department: 'Student Affairs',
        leaveType: 'Unpaid Leave', dateFrom: '2026-05-05', dateTo: '2026-05-07', days: 3,
        reason: 'Extended personal travel.',
        attachment: null, submittedAt: '2026-04-28', balanceBefore: 0, balanceAfter: 0,
        status: 'Rejected',
        dayDetails: [
            { date: '2026-05-05', slot: 'Full Day', count: 1, decision: 'rejected' },
            { date: '2026-05-06', slot: 'Full Day', count: 1, decision: 'rejected' },
            { date: '2026-05-07', slot: 'Full Day', count: 1, decision: 'rejected' },
        ],
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Sarah Lim', status: 'Approved', date: '2026-04-29', remark: null },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Rejected', date: '2026-04-30', remark: 'Peak period — insufficient coverage in Student Affairs.' },
        ],
    },
    {
        id: 8, reference: 'LV-2026-0019', applicant: 'Dr. Amir Zain bin Omar', initials: 'AZ', staffNo: 'AC-0188', position: 'Senior Lecturer', department: 'Faculty of Computing',
        leaveType: 'Hajj Leave', dateFrom: '2026-07-01', dateTo: '2026-07-20', days: 20,
        reason: 'Performing Hajj pilgrimage — once in a lifetime entitlement.',
        attachment: 'hajj-visa-letter.pdf', submittedAt: '2026-04-15', balanceBefore: 40, balanceAfter: 20,
        status: 'Pending',
        dayDetails: [
            { date: '2026-07-01 → 2026-07-20', slot: 'Full Day', count: 20, decision: 'pending' },
        ],
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Prof. Dr. Rahim Sani', status: 'Approved', date: '2026-04-16', remark: 'Supported. Classes covered by adjunct.' },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Pending', date: null, remark: null },
        ],
    },
]);

const searchQuery = ref('');
const statusFilter = ref<'all' | 'Pending' | 'Approved' | 'Rejected' | 'Review'>('all');

const filteredLeaves = computed(() => {
    return applications.value.filter((app) => {
        const matchesSearch = app.applicant.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            app.reference.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            app.department.toLowerCase().includes(searchQuery.value.toLowerCase());
        const matchesStatus = statusFilter.value === 'all' || app.status === statusFilter.value;
        return matchesSearch && matchesStatus;
    });
});

function badgeVariant(status: LeaveApp['status']): 'default' | 'secondary' | 'outline' | 'destructive' {
    switch (status) {
        case 'Approved': return 'default';
        case 'Pending': return 'secondary';
        case 'Review': return 'outline';
        case 'Rejected': return 'destructive';
    }
}

// --- Detail drawer ---
const detailOpen = ref(false);
const selectedApp = ref<LeaveApp | null>(null);
const decisionRemark = ref('');

function openDetail(app: LeaveApp) {
    selectedApp.value = app;
    decisionRemark.value = '';
    detailOpen.value = true;
}

const canDecide = computed(() => selectedApp.value?.status === 'Pending' || selectedApp.value?.status === 'Review');

function approveApp() {
    if (!selectedApp.value) return;
    const app = selectedApp.value;
    app.status = 'Approved';
    app.dayDetails.forEach(d => { d.decision = 'approved'; });
    const hrStep = app.approvalTrail.find(s => s.stage === 'HR Officer');
    if (hrStep) {
        hrStep.status = 'Approved';
        hrStep.date = new Date().toISOString().slice(0, 10);
        hrStep.remark = decisionRemark.value || null;
    }
    detailOpen.value = false;
}

function rejectApp() {
    if (!selectedApp.value) return;
    const app = selectedApp.value;
    app.status = 'Rejected';
    app.dayDetails.forEach(d => { d.decision = 'rejected'; });
    const hrStep = app.approvalTrail.find(s => s.stage === 'HR Officer');
    if (hrStep) {
        hrStep.status = 'Rejected';
        hrStep.date = new Date().toISOString().slice(0, 10);
        hrStep.remark = decisionRemark.value || null;
    }
    detailOpen.value = false;
}

function stepColor(status: ApprovalStep['status']): string {
    switch (status) {
        case 'Approved': return 'text-emerald-600';
        case 'Rejected': return 'text-rose-600';
        case 'Pending': return 'text-amber-600';
        default: return 'text-muted-foreground';
    }
}
</script>

<template>
    <HRMSLayout title="Leave Applications">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Leave Applications</h1>
                <p class="mt-1 text-sm text-muted-foreground">Review, approve, or reject employee leave applications.</p>
            </div>
            <Button>
                <Plus class="size-4" />
                Add Leave Application
            </Button>
        </div>

        <AppDataCard title="Leave Application Records" icon="calendar" variant="section" class="mt-6">
            <template #actions>
                <Badge variant="muted">{{ filteredLeaves.length }} of {{ applications.length }}</Badge>
            </template>

            <div class="flex flex-wrap items-center gap-3 border-b p-4">
                <div class="relative flex-1 min-w-[200px]">
                    <Search class="absolute left-3 top-1/2 -translate-y-1/2 size-4 text-muted-foreground" />
                    <Input v-model="searchQuery" placeholder="Search applicant or reference..." class="pl-9" />
                </div>
                <Select v-model="statusFilter">
                    <SelectTrigger class="w-[160px]">
                        <SelectValue placeholder="All statuses" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all">All statuses</SelectItem>
                        <SelectItem value="Pending">Pending</SelectItem>
                        <SelectItem value="Approved">Approved</SelectItem>
                        <SelectItem value="Rejected">Rejected</SelectItem>
                        <SelectItem value="Review">Review</SelectItem>
                    </SelectContent>
                </Select>
            </div>

            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Reference</TableHead>
                        <TableHead>Applicant</TableHead>
                        <TableHead>Department</TableHead>
                        <TableHead>Leave Type</TableHead>
                        <TableHead>From</TableHead>
                        <TableHead>To</TableHead>
                        <TableHead>Days</TableHead>
                        <TableHead>Status</TableHead>
                        <TableHead class="text-right">Actions</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="app in filteredLeaves" :key="app.id" class="cursor-pointer" @click="openDetail(app)">
                        <TableCell class="font-semibold">{{ app.reference }}</TableCell>
                        <TableCell class="font-semibold">{{ app.applicant }}</TableCell>
                        <TableCell>{{ app.department }}</TableCell>
                        <TableCell>{{ app.leaveType }}</TableCell>
                        <TableCell class="text-muted-foreground">{{ app.dateFrom }}</TableCell>
                        <TableCell class="text-muted-foreground">{{ app.dateTo }}</TableCell>
                        <TableCell class="text-center">{{ app.days }}</TableCell>
                        <TableCell>
                            <Badge :variant="badgeVariant(app.status)">
                                {{ app.status }}
                            </Badge>
                        </TableCell>
                        <TableCell class="text-right">
                            <div class="flex justify-end gap-1">
                                <Button variant="ghost" size="icon-sm" title="View details" @click.stop="openDetail(app)">
                                    <Eye class="size-4 text-slate-600 hover:text-blue-600" />
                                </Button>
                            </div>
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="filteredLeaves.length === 0">
                        <TableCell colspan="9" class="text-center text-muted-foreground py-8">
                            No leave applications found.
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </AppDataCard>

        <!-- Detail drawer -->
        <Sheet v-model:open="detailOpen">
            <SheetContent class="w-full overflow-y-auto sm:max-w-xl">
                <SheetHeader v-if="selectedApp">
                    <div class="flex items-center gap-3">
                        <Avatar class="size-11">
                            <AvatarFallback class="bg-primary/10 font-semibold text-primary">{{ selectedApp.initials }}</AvatarFallback>
                        </Avatar>
                        <div>
                            <SheetTitle>{{ selectedApp.applicant }}</SheetTitle>
                            <SheetDescription>{{ selectedApp.reference }} · Submitted {{ selectedApp.submittedAt }}</SheetDescription>
                        </div>
                        <Badge :variant="badgeVariant(selectedApp.status)" class="ml-auto">{{ selectedApp.status }}</Badge>
                    </div>
                </SheetHeader>

                <div v-if="selectedApp" class="mt-6 space-y-6">
                    <!-- Applicant info -->
                    <div class="grid grid-cols-3 gap-3 rounded-lg border p-3 text-sm">
                        <div class="flex items-center gap-2">
                            <User class="size-4 text-muted-foreground" />
                            <div>
                                <p class="text-xs text-muted-foreground">Staff No</p>
                                <p class="font-medium">{{ selectedApp.staffNo }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <Briefcase class="size-4 text-muted-foreground" />
                            <div>
                                <p class="text-xs text-muted-foreground">Position</p>
                                <p class="font-medium">{{ selectedApp.position }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <Building2 class="size-4 text-muted-foreground" />
                            <div>
                                <p class="text-xs text-muted-foreground">Department</p>
                                <p class="font-medium">{{ selectedApp.department }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Leave summary -->
                    <div>
                        <div class="flex items-center justify-between">
                            <h3 class="font-semibold">{{ selectedApp.leaveType }}</h3>
                            <Badge variant="secondary">{{ selectedApp.days }} day{{ selectedApp.days > 1 ? 's' : '' }}</Badge>
                        </div>
                        <p class="mt-1 text-sm text-muted-foreground">{{ selectedApp.dateFrom }} → {{ selectedApp.dateTo }}</p>

                        <div class="mt-3 rounded-lg border">
                            <div class="flex items-center justify-between border-b bg-muted/40 px-3 py-2 text-xs font-medium text-muted-foreground">
                                <span>Date</span>
                                <span>Slot</span>
                                <span>Days</span>
                                <span>Decision</span>
                            </div>
                            <div v-for="day in selectedApp.dayDetails" :key="day.date" class="flex items-center justify-between px-3 py-2 text-sm border-b last:border-0">
                                <span class="font-medium">{{ day.date }}</span>
                                <span class="text-muted-foreground">{{ day.slot }}</span>
                                <span>{{ day.count }}</span>
                                <Badge :variant="day.decision === 'approved' ? 'default' : day.decision === 'rejected' ? 'destructive' : 'secondary'">
                                    {{ day.decision }}
                                </Badge>
                            </div>
                        </div>

                        <div class="mt-3 flex items-center gap-4 rounded-lg bg-muted/40 px-3 py-2 text-sm">
                            <span class="text-muted-foreground">Balance:</span>
                            <span class="font-medium">{{ selectedApp.balanceBefore }} → {{ selectedApp.balanceAfter }} days</span>
                        </div>
                    </div>

                    <!-- Reason & attachment -->
                    <div>
                        <h3 class="text-sm font-semibold">Reason</h3>
                        <p class="mt-1 text-sm text-muted-foreground">{{ selectedApp.reason }}</p>
                        <div v-if="selectedApp.attachment" class="mt-3 flex items-center justify-between rounded-lg border p-3">
                            <div class="flex items-center gap-2 text-sm">
                                <Paperclip class="size-4 text-muted-foreground" />
                                <span class="font-medium">{{ selectedApp.attachment }}</span>
                            </div>
                            <Button variant="ghost" size="icon-sm" title="Download attachment">
                                <Download class="size-4" />
                            </Button>
                        </div>
                    </div>

                    <Separator />

                    <!-- Approval trail -->
                    <div>
                        <h3 class="text-sm font-semibold mb-3">Approval Trail</h3>
                        <div class="space-y-3">
                            <div v-for="step in selectedApp.approvalTrail" :key="step.stage" class="flex gap-3">
                                <div class="mt-0.5">
                                    <CheckCircle2 v-if="step.status === 'Approved'" class="size-5 text-emerald-600" />
                                    <XCircle v-else-if="step.status === 'Rejected'" class="size-5 text-rose-600" />
                                    <Calendar v-else class="size-5 text-amber-500" />
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center justify-between">
                                        <p class="text-sm font-medium">{{ step.stage }}</p>
                                        <p class="text-xs" :class="stepColor(step.status)">{{ step.status }}</p>
                                    </div>
                                    <p class="text-xs text-muted-foreground">{{ step.approver }}<span v-if="step.date"> · {{ step.date }}</span></p>
                                    <p v-if="step.remark" class="mt-1 rounded bg-muted/50 px-2 py-1 text-xs text-muted-foreground">"{{ step.remark }}"</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Decision -->
                    <div v-if="canDecide" class="space-y-3 rounded-lg border p-4">
                        <Label for="decision-remark">Remark (optional)</Label>
                        <Textarea id="decision-remark" v-model="decisionRemark" placeholder="Add a remark for the applicant..." rows="2" />
                        <div class="flex gap-2">
                            <Button variant="destructive" class="flex-1" @click="rejectApp">
                                <XCircle class="size-4" /> Reject
                            </Button>
                            <Button class="flex-1" @click="approveApp">
                                <CheckCircle2 class="size-4" /> Approve
                            </Button>
                        </div>
                    </div>
                </div>
            </SheetContent>
        </Sheet>
    </HRMSLayout>
</template>
