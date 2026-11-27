<script setup lang="ts">
import HRMSLayout from '../../../Layouts/HRMSLayout.vue';
import { ref, computed } from 'vue';
import { Plus, Eye, Search, CheckCircle2, XCircle, Calendar, Download, GraduationCap, MapPin, Building2, Briefcase, User, Wallet, FileText } from '@lucide/vue';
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

type ApprovalStep = {
    stage: string;
    approver: string;
    status: 'Approved' | 'Pending' | 'Rejected' | 'Waiting';
    date: string | null;
    remark: string | null;
};

type SupportDoc = {
    name: string;
};

type CostBreakdown = {
    label: string;
    amount: number;
};

type TrainingApp = {
    id: number;
    reference: string;
    applicant: string;
    initials: string;
    staffNo: string;
    position: string;
    department: string;
    courseTitle: string;
    organizer: string;
    location: string;
    dateFrom: string;
    dateTo: string;
    description: string;
    costBreakdown: CostBreakdown[];
    totalAmount: number;
    payType: 'Advance' | 'Reimbursement';
    annualAllowance: number;
    remainingAllowance: number;
    supportDocs: SupportDoc[];
    submittedAt: string;
    status: 'Pending' | 'Approved' | 'Rejected' | 'Review';
    approvalTrail: ApprovalStep[];
};

const applications = ref<TrainingApp[]>([
    {
        id: 1, reference: 'TR-2026-0042', applicant: 'Nur Aisyah binti Hassan', initials: 'NA', staffNo: 'AC-0152', position: 'Senior Executive', department: 'Finance',
        courseTitle: 'Certified Internal Auditor (CIA) Preparation Course',
        organizer: 'Institute of Internal Auditors (IIA) Malaysia',
        location: 'Kuala Lumpur',
        dateFrom: '2026-07-20', dateTo: '2026-07-24',
        description: '5-day intensive preparation for CIA Part 1 — Essentials of Internal Auditing. Includes study materials and mock examinations.',
        costBreakdown: [
            { label: 'Course Fee', amount: 2800 },
            { label: 'Travel & Transport', amount: 350 },
            { label: 'Accommodation (4 nights)', amount: 800 },
        ],
        totalAmount: 3950,
        payType: 'Reimbursement',
        annualAllowance: 5000,
        remainingAllowance: 1050,
        supportDocs: [{ name: 'course-brochure.pdf' }, { name: 'fee-structure.pdf' }, { name: 'iiia-registration.pdf' }],
        submittedAt: '2026-07-01',
        status: 'Pending',
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Aiman Hakim', status: 'Approved', date: '2026-07-02', remark: 'Good for professional development.' },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Pending', date: null, remark: null },
        ],
    },
    {
        id: 2, reference: 'TR-2026-0045', applicant: 'Ravi a/l Kumar', initials: 'RK', staffNo: 'AC-0087', position: 'System Analyst', department: 'IT Services',
        courseTitle: 'AWS Solutions Architect — Associate Certification',
        organizer: 'Amazon Web Services (AWS) Training',
        location: 'Online (Remote)',
        dateFrom: '2026-07-15', dateTo: '2026-07-15',
        description: 'Self-paced online training with included exam voucher for SAA-C03 certification.',
        costBreakdown: [
            { label: 'Course Fee (incl. exam)', amount: 900 },
        ],
        totalAmount: 900,
        payType: 'Self',
        annualAllowance: 5000,
        remainingAllowance: 4100,
        supportDocs: [{ name: 'aws-course-outline.pdf' }, { name: 'enrollment-receipt.jpg' }],
        submittedAt: '2026-07-05',
        status: 'Approved',
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Farid Kamil', status: 'Approved', date: '2026-07-05', remark: 'Relevant for cloud migration projects.' },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Approved', date: '2026-07-07', remark: 'Self-funded, no budget impact.' },
        ],
    },
    {
        id: 3, reference: 'TR-2026-0038', applicant: 'Daniel bin Tan', initials: 'DT', staffNo: 'AC-0119', position: 'Executive', department: 'Student Affairs',
        courseTitle: 'Higher Education Management Programme (HEMP)',
        organizer: 'Higher Education Academy Malaysia (HEA)',
        location: 'Putrajaya',
        dateFrom: '2026-08-03', dateTo: '2026-08-07',
        description: 'Week-long programme on modern higher education management, student services, and quality assurance.',
        costBreakdown: [
            { label: 'Course Fee', amount: 3500 },
            { label: 'Travel & Transport', amount: 200 },
            { label: 'Accommodation (4 nights)', amount: 700 },
        ],
        totalAmount: 4400,
        payType: 'Advance',
        annualAllowance: 5000,
        remainingAllowance: 600,
        supportDocs: [{ name: 'heamp-brochure.pdf' }, { name: 'funding-approval-letter.pdf' }],
        submittedAt: '2026-07-08',
        status: 'Review',
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Sarah Lim', status: 'Approved', date: '2026-07-09', remark: 'Valuable for student affairs team.' },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Pending', date: null, remark: null },
        ],
    },
    {
        id: 4, reference: 'TR-2026-0035', applicant: 'Siti Mariam binti Ismail', initials: 'SM', staffNo: 'AC-0074', position: 'Administrative Assistant', department: 'Registry',
        courseTitle: 'Diploma in Records & Information Management',
        organizer: 'Malaysian Documentation Society (MADOC)',
        location: 'Penang',
        dateFrom: '2026-06-10', dateTo: '2026-06-20',
        description: '10-day diploma programme covering records lifecycle, digital archiving, and compliance (PDPA).',
        costBreakdown: [
            { label: 'Course Fee', amount: 4500 },
            { label: 'Travel & Transport', amount: 280 },
            { label: 'Accommodation (9 nights)', amount: 1620 },
        ],
        totalAmount: 6400,
        payType: 'Advance',
        annualAllowance: 5000,
        remainingAllowance: 0,
        supportDocs: [{ name: 'madoc-diploma-outline.pdf' }, { name: 'sponsorship-letter.pdf' }, { name: 'cofunding-agreement.pdf' }],
        submittedAt: '2026-05-20',
        status: 'Approved',
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Rohana binti Yusof', status: 'Approved', date: '2026-05-21', remark: 'Critical for digitisation project.' },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Approved', date: '2026-05-23', remark: 'Co-funded — department covers 60%, university covers 40%.' },
        ],
    },
    {
        id: 5, reference: 'TR-2026-0031', applicant: 'Melissa Wong Li Mei', initials: 'MW', staffNo: 'AC-0098', position: 'Accountant', department: 'Finance',
        courseTitle: 'Advanced Excel for Financial Modelling & Analysis',
        organizer: 'Internal HRD Corp Registered Course',
        location: 'Bangi (HRD Corp Training Centre)',
        dateFrom: '2026-06-15', dateTo: '2026-06-16',
        description: '2-day course on advanced Excel techniques for finance professionals — pivot tables, macros, VBA.',
        costBreakdown: [
            { label: 'Course Fee', amount: 1200 },
        ],
        totalAmount: 1200,
        payType: 'Fully Sponsored',
        annualAllowance: 5000,
        remainingAllowance: 5000,
        supportDocs: [{ name: 'hrdcorp-registration.pdf' }],
        submittedAt: '2026-06-01',
        status: 'Approved',
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Aiman Hakim', status: 'Approved', date: '2026-06-01', remark: null },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Approved', date: '2026-06-02', remark: 'Fully sponsored by HRD Corp — no cost to UniSys.' },
        ],
    },
    {
        id: 6, reference: 'TR-2026-0028', applicant: 'Ahmad Faisal bin Razak', initials: 'AF', staffNo: 'AC-0201', position: 'Lecturer', department: 'Faculty of Engineering',
        courseTitle: 'Project Management Professional (PMP) Certification',
        organizer: 'PMI Malaysia Chapter',
        location: 'Kuala Lumpur',
        dateFrom: '2026-07-05', dateTo: '2026-07-05',
        description: 'PMP exam preparation workshop (35 contact hours) followed by certification exam.',
        costBreakdown: [
            { label: 'Workshop Fee', amount: 2200 },
            { label: 'Exam Fee (PMI Member)', amount: 1000 },
            { label: 'Travel & Transport', amount: 150 },
        ],
        totalAmount: 3350,
        payType: 'Self',
        annualAllowance: 5000,
        remainingAllowance: 1650,
        supportDocs: [{ name: 'pmp-workshop-brochure.pdf' }, { name: 'pmi-membership.jpg' }],
        submittedAt: '2026-06-18',
        status: 'Rejected',
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Prof. Dr. Halim', status: 'Approved', date: '2026-06-19', remark: 'Good qualification for engineering management.' },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Rejected', date: '2026-06-21', remark: 'Self-funded PMP not aligned with current development plan. Consider PM project management training instead.' },
        ],
    },
    {
        id: 7, reference: 'TR-2026-0024', applicant: 'Chan Mei Ling', initials: 'CM', staffNo: 'AC-0063', position: 'Counselor', department: 'Student Affairs',
        courseTitle: 'Certified Career Development Facilitator (CDFA)',
        organizer: 'ASEAN Career Development Society',
        location: 'Singapore',
        dateFrom: '2026-08-10', dateTo: '2026-08-14',
        description: '5-day international certification program on career counseling frameworks and practicum.',
        costBreakdown: [
            { label: 'Course Fee', amount: 4800 },
            { label: 'Airfare (KL–Singapore)', amount: 450 },
            { label: 'Accommodation (4 nights)', amount: 960 },
            { label: 'Per Diem', amount: 200 },
        ],
        totalAmount: 6410,
        payType: 'Advance',
        annualAllowance: 5000,
        remainingAllowance: 0,
        supportDocs: [{ name: 'cdfa-programme.pdf' }, { name: 'sponsors-support-letter.pdf' }, { name: 'visa-support-docs.pdf' }],
        submittedAt: '2026-07-10',
        status: 'Pending',
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Sarah Lim', status: 'Approved', date: '2026-07-11', remark: 'Career services will benefit greatly.' },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Pending', date: null, remark: null },
        ],
    },
    {
        id: 8, reference: 'TR-2026-0019', applicant: 'Dr. Amir Zain bin Omar', initials: 'AZ', staffNo: 'AC-0188', position: 'Senior Lecturer', department: 'Faculty of Computing',
        courseTitle: 'AI in Education Conference & Workshop',
        organizer: 'IEEE Education Society / UNESCO',
        location: 'Tokyo, Japan',
        dateFrom: '2026-09-08', dateTo: '2026-09-12',
        description: 'International conference exploring AI applications in higher education, including hands-on workshops on generative AI tools for teaching.',
        costBreakdown: [
            { label: 'Conference Fee (Early Bird)', amount: 600 },
            { label: 'Airfare (KL–Tokyo)', amount: 1800 },
            { label: 'Accommodation (4 nights)', amount: 1600 },
        ],
        totalAmount: 4000,
        payType: 'Advance',
        annualAllowance: 5000,
        remainingAllowance: 1000,
        supportDocs: [{ name: 'conference-cfp.pdf' }, { name: 'abstract-accepted.pdf' }, { name: 'travel-authorization.pdf' }],
        submittedAt: '2026-07-12',
        status: 'Approved',
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Prof. Dr. Rahim Sani', status: 'Approved', date: '2026-07-13', remark: 'Important for computing faculty\'s AI initiative.' },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Approved', date: '2026-07-15', remark: 'Travelling research grant covers 70%.' },
        ],
    },
]);

const searchQuery = ref('');
const statusFilter = ref<'all' | 'Pending' | 'Approved' | 'Rejected' | 'Review'>('all');

const filteredTraining = computed(() => {
    return applications.value.filter((app) => {
        const matchesSearch = app.applicant.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            app.reference.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            app.department.toLowerCase().includes(searchQuery.value.toLowerCase());
        const matchesStatus = statusFilter.value === 'all' || app.status === statusFilter.value;
        return matchesSearch && matchesStatus;
    });
});

function badgeVariant(status: TrainingApp['status']): 'default' | 'secondary' | 'outline' | 'destructive' {
    switch (status) {
        case 'Approved': return 'default';
        case 'Pending': return 'secondary';
        case 'Review': return 'outline';
        case 'Rejected': return 'destructive';
    }
}

// --- Detail drawer ---
const detailOpen = ref(false);
const selectedApp = ref<TrainingApp | null>(null);
const decisionRemark = ref('');

function openDetail(app: TrainingApp) {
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

function formatCurrency(n: number): string {
    return `RM ${n.toFixed(2)}`;
}
</script>

<template>
    <HRMSLayout title="Training Applications">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Training Applications</h1>
                <p class="mt-1 text-sm text-muted-foreground">Review, approve, or reject employee training and development requests.</p>
            </div>
            <Button>
                <Plus class="size-4" />
                Add Training Application
            </Button>
        </div>

        <AppDataCard title="Training Application Records" icon="book-open" variant="section" class="mt-6">
            <template #actions>
                <Badge variant="muted">{{ filteredTraining.length }} of {{ applications.length }}</Badge>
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
                        <TableHead>Course</TableHead>
                        <TableHead>Date</TableHead>
                        <TableHead>Amount</TableHead>
                        <TableHead>Pay Type</TableHead>
                        <TableHead>Status</TableHead>
                        <TableHead class="text-right">Actions</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="app in filteredTraining" :key="app.id" class="cursor-pointer" @click="openDetail(app)">
                        <TableCell class="font-semibold">{{ app.reference }}</TableCell>
                        <TableCell class="font-semibold">{{ app.applicant }}</TableCell>
                        <TableCell>{{ app.department }}</TableCell>
                        <TableCell class="max-w-[200px] truncate" :title="app.courseTitle">{{ app.courseTitle }}</TableCell>
                        <TableCell class="text-muted-foreground">{{ app.dateFrom }} → {{ app.dateTo }}</TableCell>
                        <TableCell class="font-semibold">{{ formatCurrency(app.totalAmount) }}</TableCell>
                        <TableCell><Badge variant="outline">{{ app.payType }}</Badge></TableCell>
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
                    <TableRow v-if="filteredTraining.length === 0">
                        <TableCell colspan="9" class="text-center text-muted-foreground py-8">
                            No training applications found.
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

                    <!-- Training details -->
                    <div>
                        <h3 class="font-semibold flex items-center gap-2">
                            <GraduationCap class="size-4" />
                            {{ selectedApp.courseTitle }}
                        </h3>
                        <p class="mt-1 text-sm text-muted-foreground">by {{ selectedApp.organizer }}</p>

                        <div class="mt-3 rounded-lg border px-3 py-2 text-sm space-y-1">
                            <div class="flex justify-between">
                                <span class="text-muted-foreground">Location</span>
                                <span class="flex items-center gap-1"><MapPin class="size-3" />{{ selectedApp.location }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-muted-foreground">Dates</span>
                                <span class="font-medium">{{ selectedApp.dateFrom }} → {{ selectedApp.dateTo }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-muted-foreground">Pay Type</span>
                                <Badge variant="outline">{{ selectedApp.payType }}</Badge>
                            </div>
                        </div>

                        <p v-if="selectedApp.description" class="mt-3 text-sm text-muted-foreground">{{ selectedApp.description }}</p>

                        <!-- Cost breakdown -->
                        <div class="mt-4">
                            <h4 class="text-sm font-semibold flex items-center gap-2">
                                <Wallet class="size-4" />
                                Cost Breakdown
                            </h4>
                            <div class="mt-2 rounded-lg border">
                                <div v-for="(c, i) in selectedApp.costBreakdown" :key="i" class="flex items-center justify-between border-b last:border-0 px-3 py-2 text-sm">
                                    <span>{{ c.label }}</span>
                                    <span class="font-medium">{{ formatCurrency(c.amount) }}</span>
                                </div>
                                <div class="flex items-center justify-between border-t bg-muted/40 px-3 py-2 text-sm font-semibold">
                                    <span>Total</span>
                                    <span>{{ formatCurrency(selectedApp.totalAmount) }}</span>
                                </div>
                            </div>

                            <!-- Allowance balance -->
                            <div class="mt-3 flex items-center justify-between rounded-lg bg-muted/40 px-3 py-2 text-sm">
                                <span class="text-muted-foreground">Annual Training Allowance:</span>
                                <span class="font-medium">{{ formatCurrency(selectedApp.annualAllowance) }} available, {{ formatCurrency(selectedApp.remainingAllowance) }} remaining</span>
                            </div>
                        </div>

                        <!-- Support documents -->
                        <div v-if="selectedApp.supportDocs.length > 0" class="mt-4">
                            <h4 class="text-sm font-semibold flex items-center gap-2">
                                <FileText class="size-4" />
                                Support Documents ({{ selectedApp.supportDocs.length }})
                            </h4>
                            <div class="mt-2 space-y-1">
                                <div v-for="(doc, i) in selectedApp.supportDocs" :key="i" class="flex items-center justify-between rounded-lg border px-3 py-2 text-sm">
                                    <span class="text-muted-foreground">{{ doc.name }}</span>
                                    <Button variant="ghost" size="icon-sm" title="Download document">
                                        <Download class="size-4" />
                                    </Button>
                                </div>
                            </div>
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
