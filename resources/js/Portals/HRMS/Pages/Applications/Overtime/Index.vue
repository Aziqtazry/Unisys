<script setup lang="ts">
import HRMSLayout from '../../../Layouts/HRMSLayout.vue';
import { ref, computed } from 'vue';
import { Plus, Eye, Search, CheckCircle2, XCircle, Calendar, Download, Clock, User, Building2, Briefcase, DollarSign } from '@lucide/vue';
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

const OTRate = { Normal: 1.0, 'Rest Day': 2.0, 'Public Holiday': 3.0 } as const;
const BaseHourlyRate = 38; // RM 38/hr baseline

type OTEntry = {
    date: string;
    task: string;
    timeStart: string;
    timeEnd: string;
    totalHours: number;
    isRestDay: boolean;
};

type ApprovalStep = {
    stage: string;
    approver: string;
    status: 'Approved' | 'Pending' | 'Rejected' | 'Waiting';
    date: string | null;
    remark: string | null;
};

type OvertimeApp = {
    id: number;
    reference: string;
    applicant: string;
    initials: string;
    staffNo: string;
    position: string;
    department: string;
    otType: 'Normal' | 'Rest Day' | 'Public Holiday';
    entries: OTEntry[];
    reason: string | null;
    totalHours: number;
    payoutEstimate: number;
    submittedAt: string;
    status: 'Pending' | 'Approved' | 'Rejected' | 'Review';
    approvalTrail: ApprovalStep[];
};

const applications = ref<OvertimeApp[]>([
    {
        id: 1, reference: 'OT-2026-0042', applicant: 'Nur Aisyah binti Hassan', initials: 'NA', staffNo: 'AC-0152', position: 'Senior Executive', department: 'Finance',
        otType: 'Rest Day',
        entries: [
            { date: '2026-06-14', task: 'Month-end financial closing backup', timeStart: '08:00', timeEnd: '16:00', totalHours: 8, isRestDay: true },
        ],
        totalHours: 8,
        payoutEstimate: 8 * BaseHourlyRate * OTRate['Rest Day'],
        reason: 'Urgent month-end closing required — finance team short-staffed.',
        submittedAt: '2026-06-12',
        status: 'Pending',
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Aiman Hakim', status: 'Approved', date: '2026-06-12', remark: 'Approved, urgent closing needed.' },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Pending', date: null, remark: null },
        ],
    },
    {
        id: 2, reference: 'OT-2026-0045', applicant: 'Ravi a/l Kumar', initials: 'RK', staffNo: 'AC-0087', position: 'System Analyst', department: 'IT Services',
        otType: 'Normal',
        entries: [
            { date: '2026-06-20', task: 'Server room upgrade support', timeStart: '17:30', timeEnd: '21:30', totalHours: 4, isRestDay: false },
            { date: '2026-06-21', task: 'Server room upgrade support (phase 2)', timeStart: '17:00', timeEnd: '22:00', totalHours: 5, isRestDay: false },
        ],
        totalHours: 9,
        payoutEstimate: 9 * BaseHourlyRate * OTRate.Normal,
        reason: 'Critical server infrastructure upgrade with vendor coordination.',
        submittedAt: '2026-06-18',
        status: 'Review',
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Farid Kamil', status: 'Approved', date: '2026-06-18', remark: null },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Pending', date: null, remark: null },
        ],
    },
    {
        id: 3, reference: 'OT-2026-0038', applicant: 'Daniel bin Tan', initials: 'DT', staffNo: 'AC-0119', position: 'Executive', department: 'Student Affairs',
        otType: 'Normal',
        entries: [
            { date: '2026-06-03', task: 'Career fair booth setup and coordination', timeStart: '09:00', timeEnd: '17:00', totalHours: 8, isRestDay: false },
        ],
        totalHours: 8,
        payoutEstimate: 8 * BaseHourlyRate * OTRate.Normal,
        reason: 'Career Fair 2026 — setup, coordination with exhibitors, and teardown.',
        submittedAt: '2026-06-01',
        status: 'Approved',
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Sarah Lim', status: 'Approved', date: '2026-06-01', remark: 'Event OT is standard.' },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Approved', date: '2026-06-02', remark: null },
        ],
    },
    {
        id: 4, reference: 'OT-2026-0035', applicant: 'Siti Mariam binti Ismail', initials: 'SM', staffNo: 'AC-0074', position: 'Administrative Assistant', department: 'Registry',
        otType: 'Public Holiday',
        entries: [
            { date: '2026-06-19', task: 'Annual convocation event — registration desk', timeStart: '07:30', timeEnd: '15:30', totalHours: 8, isRestDay: false },
        ],
        totalHours: 8,
        payoutEstimate: 8 * BaseHourlyRate * OTRate['Public Holiday'],
        reason: 'Convocation ceremony — volunteer registration and guest assistance.',
        submittedAt: '2026-06-15',
        status: 'Approved',
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Rohana binti Yusof', status: 'Approved', date: '2026-06-15', remark: null },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Approved', date: '2026-06-16', remark: null },
        ],
    },
    {
        id: 5, reference: 'OT-2026-0031', applicant: 'Ahmad Faisal bin Razak', initials: 'AF', staffNo: 'AC-0201', position: 'Lecturer', department: 'Faculty of Engineering',
        otType: 'Normal',
        entries: [
            { date: '2026-05-27', task: 'Lab equipment calibration and safety check', timeStart: '14:00', timeEnd: '18:00', totalHours: 4, isRestDay: false },
        ],
        totalHours: 4,
        payoutEstimate: 4 * BaseHourlyRate * OTRate.Normal,
        reason: 'Scheduled calibration before next semester lab sessions.',
        submittedAt: '2026-05-25',
        status: 'Rejected',
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Prof. Dr. Halim', status: 'Approved', date: '2026-05-25', remark: null },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Rejected', date: '2026-05-27', remark: 'Lab calibration falls under department budget, not OT eligible.' },
        ],
    },
    {
        id: 6, reference: 'OT-2026-0028', applicant: 'Chan Mei Ling', initials: 'CM', staffNo: 'AC-0063', position: 'Counselor', department: 'Student Affairs',
        otType: 'Normal',
        entries: [
            { date: '2026-06-05', task: 'Career guidance workshop preparation', timeStart: '17:00', timeEnd: '20:00', totalHours: 3, isRestDay: false },
        ],
        totalHours: 3,
        payoutEstimate: 3 * BaseHourlyRate * OTRate.Normal,
        reason: 'Career guidance workshop materials and venue preparation.',
        submittedAt: '2026-06-03',
        status: 'Approved',
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Sarah Lim', status: 'Approved', date: '2026-06-03', remark: null },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Approved', date: '2026-06-04', remark: null },
        ],
    },
    {
        id: 7, reference: 'OT-2026-0024', applicant: 'Dr. Amir Zain bin Omar', initials: 'AZ', staffNo: 'AC-0188', position: 'Senior Lecturer', department: 'Faculty of Computing',
        otType: 'Rest Day',
        entries: [
            { date: '2026-06-27', task: 'AWS certification exam proctoring support', timeStart: '09:00', timeEnd: '17:00', totalHours: 8, isRestDay: true },
        ],
        totalHours: 8,
        payoutEstimate: 8 * BaseHourlyRate * OTRate['Rest Day'],
        reason: 'Weekend proctoring session for students writing AWS certification.',
        submittedAt: '2026-06-24',
        status: 'Pending',
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Prof. Dr. Rahim Sani', status: 'Approved', date: '2026-06-24', remark: 'Good to have students certified.' },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Pending', date: null, remark: null },
        ],
    },
    {
        id: 8, reference: 'OT-2026-0019', applicant: 'Melissa Wong Li Mei', initials: 'MW', staffNo: 'AC-0098', position: 'Accountant', department: 'Finance',
        otType: 'Normal',
        entries: [
            { date: '2026-05-23', task: 'Audit document preparation support', timeStart: '17:00', timeEnd: '21:00', totalHours: 4, isRestDay: false },
        ],
        totalHours: 4,
        payoutEstimate: 4 * BaseHourlyRate * OTRate.Normal,
        reason: 'External auditors requested additional documentation for year-end audit.',
        submittedAt: '2026-05-21',
        status: 'Approved',
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Aiman Hakim', status: 'Approved', date: '2026-05-21', remark: 'Audit compliance is priority.' },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Approved', date: '2026-05-22', remark: null },
        ],
    },
]);

const searchQuery = ref('');
const statusFilter = ref<'all' | 'Pending' | 'Approved' | 'Rejected' | 'Review'>('all');

const filteredOT = computed(() => {
    return applications.value.filter((app) => {
        const matchesSearch = app.applicant.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            app.reference.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            app.department.toLowerCase().includes(searchQuery.value.toLowerCase());
        const matchesStatus = statusFilter.value === 'all' || app.status === statusFilter.value;
        return matchesSearch && matchesStatus;
    });
});

function badgeVariant(status: OvertimeApp['status']): 'default' | 'secondary' | 'outline' | 'destructive' {
    switch (status) {
        case 'Approved': return 'default';
        case 'Pending': return 'secondary';
        case 'Review': return 'outline';
        case 'Rejected': return 'destructive';
    }
}

// --- Detail drawer ---
const detailOpen = ref(false);
const selectedApp = ref<OvertimeApp | null>(null);
const decisionRemark = ref('');

function openDetail(app: OvertimeApp) {
    selectedApp.value = app;
    decisionRemark.value = '';
    detailOpen.value = true;
}

const canDecide = computed(() => selectedApp.value?.status === 'Pending' || selectedApp.value?.status === 'Review');

function approveApp() {
    if (!selectedApp.value) return;
    const app = selectedApp.value;
    app.status = 'Approved';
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
    <HRMSLayout title="Overtime Applications">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Overtime Applications</h1>
                <p class="mt-1 text-sm text-muted-foreground">Review, approve, or reject employee overtime requests and hours.</p>
            </div>
            <Button>
                <Plus class="size-4" />
                Add Overtime Application
            </Button>
        </div>

        <AppDataCard title="Overtime Application Records" icon="clock" variant="section" class="mt-6">
            <template #actions>
                <Badge variant="muted">{{ filteredOT.length }} of {{ applications.length }}</Badge>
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
                        <TableHead>OT Type</TableHead>
                        <TableHead>Entries</TableHead>
                        <TableHead>Total Hours</TableHead>
                        <TableHead>Status</TableHead>
                        <TableHead class="text-right">Actions</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="app in filteredOT" :key="app.id" class="cursor-pointer" @click="openDetail(app)">
                        <TableCell class="font-semibold">{{ app.reference }}</TableCell>
                        <TableCell class="font-semibold">{{ app.applicant }}</TableCell>
                        <TableCell>{{ app.department }}</TableCell>
                        <TableCell><Badge variant="outline">{{ app.otType }}</Badge></TableCell>
                        <TableCell class="text-center">{{ app.entries.length }}</TableCell>
                        <TableCell class="text-center font-semibold">{{ app.totalHours }}</TableCell>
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
                    <TableRow v-if="filteredOT.length === 0">
                        <TableCell colspan="8" class="text-center text-muted-foreground py-8">
                            No overtime applications found.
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

                    <!-- OT details -->
                    <div>
                        <div class="flex items-center justify-between">
                            <h3 class="font-semibold flex items-center gap-2">
                                <Clock class="size-4" />
                                Overtime — {{ selectedApp.otType }}
                            </h3>
                        </div>

                        <div class="mt-3 rounded-lg border">
                            <div class="flex items-center justify-between border-b bg-muted/40 px-3 py-2 text-xs font-medium text-muted-foreground">
                                <span>Date</span>
                                <span>Task</span>
                                <span>Time</span>
                                <span>Hours</span>
                            </div>
                            <div v-for="entry in selectedApp.entries" :key="entry.date" class="flex items-center justify-between border-b last:border-0 px-3 py-2 text-sm gap-2">
                                <span class="font-medium whitespace-nowrap">{{ entry.date }}</span>
                                <span class="text-muted-foreground truncate max-w-[160px]" :title="entry.task">{{ entry.task }}</span>
                                <span class="whitespace-nowrap text-muted-foreground">{{ entry.timeStart }}–{{ entry.timeEnd }}</span>
                                <span class="font-semibold whitespace-nowrap">{{ entry.totalHours }}h</span>
                            </div>
                        </div>

                        <!-- Payout summary -->
                        <div class="mt-3 flex items-center justify-between rounded-lg bg-muted/40 px-3 py-2 text-sm">
                            <div class="flex items-center gap-2">
                                <DollarSign class="size-4 text-muted-foreground" />
                                <span class="text-muted-foreground">Payout Estimate:</span>
                            </div>
                            <span class="font-semibold">{{ selectedApp.totalHours }}h × RM {{ BaseHourlyRate }} × {{ selectedApp.otType.replace('Rest Day', '2×').replace('Public Holiday', '3×').replace('Normal', '1×') }} = {{ Math.round(selectedApp.payoutEstimate * 100) / 100 | currency }}</span>
                        </div>
                        <p v-if="selectedApp.reason" class="mt-2 text-sm text-muted-foreground">{{ selectedApp.reason }}</p>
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
