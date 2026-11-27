<script setup lang="ts">
import HRMSLayout from '../../../Layouts/HRMSLayout.vue';
import { ref, computed } from 'vue';
import { Plus, Eye, Search, CheckCircle2, XCircle, Calendar, Download, FileText, User, Building2, Briefcase, Percent, Stethoscope } from '@lucide/vue';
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

type ClaimItem = {
    date: string;
    hospital: string;
    patient: string;
    relation: 'Self' | 'Spouse' | 'Child';
    benefitType: string;
    amount: number;
};

type Receipt = {
    name: string;
};

type ApprovalStep = {
    stage: string;
    approver: string;
    status: 'Approved' | 'Pending' | 'Rejected' | 'Waiting';
    date: string | null;
    remark: string | null;
};

type MedicalClaimApp = {
    id: number;
    reference: string;
    applicant: string;
    initials: string;
    staffNo: string;
    position: string;
    department: string;
    claimItems: ClaimItem[];
    totalClaimed: number;
    annualBenefit: number;
    remainingBalance: number;
    glFlag: boolean;
    receipts: Receipt[];
    reason: string | null;
    submittedAt: string;
    status: 'Pending' | 'Approved' | 'Rejected' | 'Review';
    approvalTrail: ApprovalStep[];
};

const applications = ref<MedicalClaimApp[]>([
    {
        id: 1, reference: 'MC-2026-0042', applicant: 'Nur Aisyah binti Hassan', initials: 'NA', staffNo: 'AC-0152', position: 'Senior Executive', department: 'Finance',
        claimItems: [
            { date: '2026-06-10', hospital: 'KPJ Specialist Hospital', patient: 'Self', relation: 'Self', benefitType: 'Outpatient', amount: 184.50 },
            { date: '2026-06-10', hospital: 'KPJ Specialist Hospital', patient: 'Pharmacy', relation: 'Self', benefitType: 'Medication', amount: 65.00 },
        ],
        totalClaimed: 249.50,
        annualBenefit: 1500,
        remainingBalance: 1250.50,
        glFlag: false,
        receipts: [{ name: 'bills-kpj-20260610.pdf' }, { name: 'receipt-pharmacy.pdf' }],
        reason: 'Appendicitis follow-up and medication.',
        submittedAt: '2026-06-12',
        status: 'Pending',
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Aiman Hakim', status: 'Approved', date: '2026-06-12', remark: 'Approved, send for medical verification.' },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Pending', date: null, remark: null },
            { stage: 'Finance', approver: 'TBA', status: 'Waiting', date: null, remark: null },
        ],
    },
    {
        id: 2, reference: 'MC-2026-0045', applicant: 'Daniel bin Tan', initials: 'DT', staffNo: 'AC-0119', position: 'Executive', department: 'Student Affairs',
        claimItems: [
            { date: '2026-06-13', hospital: 'Klinik Ar-Rasyid', patient: 'Self', relation: 'Self', benefitType: 'Dental', amount: 320.00 },
        ],
        totalClaimed: 320.00,
        annualBenefit: 1500,
        remainingBalance: 1180.00,
        glFlag: false,
        receipts: [{ name: 'dental-bill-arrasyid.pdf' }],
        reason: 'Root canal treatment — long overdue dental issue.',
        submittedAt: '2026-06-14',
        status: 'Review',
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Sarah Lim', status: 'Approved', date: '2026-06-14', remark: null },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Pending', date: null, remark: null },
            { stage: 'Finance', approver: 'TBA', status: 'Waiting', date: null, remark: null },
        ],
    },
    {
        id: 3, reference: 'MC-2026-0038', applicant: 'Melissa Wong Li Mei', initials: 'MW', staffNo: 'AC-0098', position: 'Accountant', department: 'Finance',
        claimItems: [
            { date: '2026-05-22', hospital: 'Hospital University Malaya', patient: 'Son (age 8)', relation: 'Child', benefitType: 'Inpatient', amount: 3250.00 },
        ],
        totalClaimed: 3250.00,
        annualBenefit: 5000,
        remainingBalance: 1750.00,
        glFlag: true,
        receipts: [{ name: 'gl-hum.pdf' }, { name: 'bills-hum-20260522.pdf' }, { name: 'discharge-summary.pdf' }],
        reason: 'Child hospitalized for pneumonia — 3-day inpatient stay.',
        submittedAt: '2026-05-24',
        status: 'Approved',
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Aiman Hakim', status: 'Approved', date: '2026-05-24', remark: 'Hope child recovers soon.' },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Approved', date: '2026-05-25', remark: null },
            { stage: 'Finance', approver: 'Kumar', status: 'Approved', date: '2026-05-27', remark: 'Reimbursed under payroll #2026-05.' },
        ],
    },
    {
        id: 4, reference: 'MC-2026-0035', applicant: 'Ravi a/l Kumar', initials: 'RK', staffNo: 'AC-0087', position: 'System Analyst', department: 'IT Services',
        claimItems: [
            { date: '2026-06-08', hospital: 'Klinik Medidana', patient: 'Self', relation: 'Self', benefitType: 'Outpatient', amount: 84.50 },
            { date: '2026-06-08', hospital: 'Pharmaniaga', patient: 'Medication', relation: 'Self', benefitType: 'Medication', amount: 42.00 },
        ],
        totalClaimed: 126.50,
        annualBenefit: 1500,
        remainingBalance: 1373.50,
        glFlag: false,
        receipts: [{ name: 'bill-arrasyid-20260608.pdf' }, { name: 'pharmacy-receipt.jpg' }],
        reason: 'Dengue test and follow-up consultation.',
        submittedAt: '2026-06-09',
        status: 'Approved',
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Farid Kamil', status: 'Approved', date: '2026-06-09', remark: null },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Approved', date: '2026-06-10', remark: null },
            { stage: 'Finance', approver: 'Kumar', status: 'Approved', date: '2026-06-12', remark: null },
        ],
    },
    {
        id: 5, reference: 'MC-2026-0031', applicant: 'Siti Mariam binti Ismail', initials: 'SM', staffNo: 'AC-0074', position: 'Administrative Assistant', department: 'Registry',
        claimItems: [
            { date: '2026-05-18', hospital: 'Klinik Prima Sejahtera', patient: 'Spouse', relation: 'Spouse', benefitType: 'Outpatient', amount: 150.00 },
        ],
        totalClaimed: 150.00,
        annualBenefit: 1000,
        remainingBalance: 850.00,
        glFlag: false,
        receipts: [{ name: 'bill-pp-20260518.pdf' }],
        reason: 'Spouse hypertension check-up and consultation.',
        submittedAt: '2026-05-20',
        status: 'Approved',
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Rohana binti Yusof', status: 'Approved', date: '2026-05-20', remark: null },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Approved', date: '2026-05-21', remark: null },
            { stage: 'Finance', approver: 'Kumar', status: 'Approved', date: '2026-05-23', remark: null },
        ],
    },
    {
        id: 6, reference: 'MC-2026-0028', applicant: 'Ahmad Faisal bin Razak', initials: 'AF', staffNo: 'AC-0201', position: 'Lecturer', department: 'Faculty of Engineering',
        claimItems: [
            { date: '2026-05-15', hospital: 'Sunway Medical Centre', patient: 'Self', relation: 'Self', benefitType: 'Specialist', amount: 880.00 },
        ],
        totalClaimed: 880.00,
        annualBenefit: 5000,
        remainingBalance: 4120.00,
        glFlag: true,
        receipts: [{ name: 'gl-sunway.pdf' }, { name: 'bills-sunway-20260515.pdf' }],
        reason: 'Cardiology consult — routine heart screening.',
        submittedAt: '2026-05-17',
        status: 'Approved',
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Prof. Dr. Halim', status: 'Approved', date: '2026-05-17', remark: null },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Approved', date: '2026-05-18', remark: null },
            { stage: 'Finance', approver: 'Kumar', status: 'Approved', date: '2026-05-20', remark: null },
        ],
    },
    {
        id: 7, reference: 'MC-2026-0024', applicant: 'Chan Mei Ling', initials: 'CM', staffNo: 'AC-0063', position: 'Counselor', department: 'Student Affairs',
        claimItems: [
            { date: '2026-05-05', hospital: 'Klinik Pergigian Dr. Lee', patient: 'Daughter (age 6)', relation: 'Child', benefitType: 'Dental', amount: 650.00 },
        ],
        totalClaimed: 650.00,
        annualBenefit: 1500,
        remainingBalance: 850.00,
        glFlag: false,
        receipts: [{ name: 'dental-bill-drlee.pdf' }],
        reason: 'Daughter dental extraction — orthodontic referral needed.',
        submittedAt: '2026-05-07',
        status: 'Rejected',
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Sarah Lim', status: 'Approved', date: '2026-05-07', remark: null },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Rejected', date: '2026-05-09', remark: 'Dental procedure requires pre-authorization for amounts exceeding RM 500. Resubmit with pre-approval.' },
            { stage: 'Finance', approver: 'TBA', status: 'Waiting', date: null, remark: null },
        ],
    },
    {
        id: 8, reference: 'MC-2026-0019', applicant: 'Dr. Amir Zain bin Omar', initials: 'AZ', staffNo: 'AC-0188', position: 'Senior Lecturer', department: 'Faculty of Computing',
        claimItems: [
            { date: '2026-06-22', hospital: 'KPJ Selangor', patient: 'Self', relation: 'Self', benefitType: 'Physiotherapy', amount: 420.00 },
        ],
        totalClaimed: 420.00,
        annualBenefit: 5000,
        remainingBalance: 4580.00,
        glFlag: false,
        receipts: [{ name: 'bill-kpj-selangor.pdf' }],
        reason: 'Post-surgery physiotherapy — knee recovery session.',
        submittedAt: '2026-06-23',
        status: 'Pending',
        approvalTrail: [
            { stage: 'Supervisor', approver: 'Prof. Dr. Rahim Sani', status: 'Approved', date: '2026-06-23', remark: 'Recovery well.' },
            { stage: 'HR Officer', approver: 'Hana Abdullah', status: 'Pending', date: null, remark: null },
            { stage: 'Finance', approver: 'TBA', status: 'Waiting', date: null, remark: null },
        ],
    },
]);

const searchQuery = ref('');
const statusFilter = ref<'all' | 'Pending' | 'Approved' | 'Rejected' | 'Review'>('all');

const filteredMC = computed(() => {
    return applications.value.filter((app) => {
        const matchesSearch = app.applicant.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            app.reference.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            app.department.toLowerCase().includes(searchQuery.value.toLowerCase());
        const matchesStatus = statusFilter.value === 'all' || app.status === statusFilter.value;
        return matchesSearch && matchesStatus;
    });
});

function badgeVariant(status: MedicalClaimApp['status']): 'default' | 'secondary' | 'outline' | 'destructive' {
    switch (status) {
        case 'Approved': return 'default';
        case 'Pending': return 'secondary';
        case 'Review': return 'outline';
        case 'Rejected': return 'destructive';
    }
}

// --- Detail drawer ---
const detailOpen = ref(false);
const selectedApp = ref<MedicalClaimApp | null>(null);
const decisionRemark = ref('');

function openDetail(app: MedicalClaimApp) {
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
    <HRMSLayout title="Medical Claims">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Medical Claims</h1>
                <p class="mt-1 text-sm text-muted-foreground">Review, approve, or reject employee medical reimbursement claims.</p>
            </div>
            <Button>
                <Plus class="size-4" />
                Add Medical Claim
            </Button>
        </div>

        <AppDataCard title="Medical Claim Records" icon="heart-pulse" variant="section" class="mt-6">
            <template #actions>
                <Badge variant="muted">{{ filteredMC.length }} of {{ applications.length }}</Badge>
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
                        <TableHead>Benefit Type</TableHead>
                        <TableHead>Date</TableHead>
                        <TableHead>Amount</TableHead>
                        <TableHead>Status</TableHead>
                        <TableHead class="text-right">Actions</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="app in filteredMC" :key="app.id" class="cursor-pointer" @click="openDetail(app)">
                        <TableCell class="font-semibold">{{ app.reference }}</TableCell>
                        <TableCell class="font-semibold">{{ app.applicant }}</TableCell>
                        <TableCell>{{ app.department }}</TableCell>
                        <TableCell>{{ app.claimItems[0]?.benefitType }}</TableCell>
                        <TableCell class="text-muted-foreground">{{ app.claimItems[0]?.date }}</TableCell>
                        <TableCell class="font-semibold">{{ formatCurrency(app.totalClaimed) }}</TableCell>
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
                    <TableRow v-if="filteredMC.length === 0">
                        <TableCell colspan="8" class="text-center text-muted-foreground py-8">
                            No medical claims found.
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

                    <!-- Claim details -->
                    <div>
                        <h3 class="font-semibold flex items-center gap-2">
                            <Stethoscope class="size-4" />
                            Claim Items
                        </h3>

                        <div class="mt-3 rounded-lg border">
                            <div class="grid grid-cols-6 border-b bg-muted/40 px-3 py-2 text-xs font-medium text-muted-foreground">
                                <span>Date</span>
                                <span>Hospital / Clinic</span>
                                <span>Patient</span>
                                <span>Benefit</span>
                                <span class="text-right">Amount</span>
                            </div>
                            <div v-for="item in selectedApp.claimItems" :key="item.date" class="grid grid-cols-6 items-center border-b last:border-0 px-3 py-2 text-sm gap-2">
                                <span class="font-medium">{{ item.date }}</span>
                                <span>{{ item.hospital }}</span>
                                <div class="flex items-center gap-1">
                                    <User class="size-3 text-muted-foreground" />
                                    <span>{{ item.patient }} <span class="text-muted-foreground">({{ item.relation }})</span></span>
                                </div>
                                <span>{{ item.benefitType }}</span>
                                <span class="text-right font-semibold">{{ formatCurrency(item.amount) }}</span>
                            </div>
                        </div>

                        <!-- Totals -->
                        <div class="mt-3 space-y-2 rounded-lg bg-muted/40 px-3 py-2 text-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-muted-foreground">Total Claimed</span>
                                <span class="font-semibold">{{ formatCurrency(selectedApp.totalClaimed) }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-muted-foreground">Annual Benefit (Grade)</span>
                                <span>{{ formatCurrency(selectedApp.annualBenefit) }}</span>
                            </div>
                            <div class="flex items-center justify-between border-t pt-2">
                                <span class="text-muted-foreground">Remaining Balance</span>
                                <span class="font-bold">{{ formatCurrency(selectedApp.remainingBalance) }}</span>
                            </div>
                        </div>

                        <!-- GL flag -->
                        <div v-if="selectedApp.glFlag" class="mt-2 flex items-center gap-2 rounded-lg bg-emerald-50 border border-emerald-200 px-3 py-2 text-sm">
                            <FileText class="size-4 text-emerald-600" />
                            <span class="font-medium text-emerald-700">Guarantee Letter (GL) Provided</span>
                        </div>

                        <!-- Receipts -->
                        <div v-if="selectedApp.receipts.length > 0" class="mt-3">
                            <h4 class="text-sm font-semibold flex items-center gap-2">
                                <FileText class="size-4" />
                                Receipts ({{ selectedApp.receipts.length }})
                            </h4>
                            <div class="mt-2 space-y-1">
                                <div v-for="(r, i) in selectedApp.receipts" :key="i" class="flex items-center justify-between rounded-lg border px-3 py-2 text-sm">
                                    <span class="text-muted-foreground">{{ r.name }}</span>
                                    <Button variant="ghost" size="icon-sm" title="Download receipt">
                                        <Download class="size-4" />
                                    </Button>
                                </div>
                            </div>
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
