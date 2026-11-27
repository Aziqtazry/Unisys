<script setup lang="ts">
import HRMSLayout from '../../Layouts/HRMSLayout.vue';
import PageHeader from '../../Components/PageHeader.vue';
import StatCard from '../../Components/StatCard.vue';
import StatusPill from '../../Components/StatusPill.vue';
import { ref, computed } from 'vue';
import { Button } from '@/Shared/Components/ui/button';
import { Badge } from '@/Shared/Components/ui/badge';
import { Textarea } from '@/Shared/Components/ui/textarea';
import { Label } from '@/Shared/Components/ui/label';
import {
    Dialog, DialogContent, DialogDescription, DialogFooter,
    DialogHeader, DialogTitle,
} from '@/Shared/Components/ui/dialog';
import {
    CalendarClock, Clock, FileText, GraduationCap, Check, X, ArrowRight,
} from '@lucide/vue';

type ApprovalType = 'leave' | 'overtime' | 'claim' | 'training';
type ApprovalStatus = 'pending' | 'approved' | 'rejected';

interface ApprovalItem {
    id: string;
    type: ApprovalType;
    applicant: string;
    department: string;
    summary: string;
    detail: string;
    submittedAt: string;
    status: ApprovalStatus;
    decidedAt?: string;
    decidedBy?: string;
    remarks?: string;
}

const approvals = ref<ApprovalItem[]>([
    {
        id: 'AP-001', type: 'leave', status: 'pending',
        applicant: 'Nur Aisyah', department: 'Finance',
        summary: 'Annual Leave · 10-12 Jun 2026 · 3 days',
        detail: 'Leave type: Annual Leave\nDuration: 3 full days\nCovering officer: Siti Mariam\nReason: Family Trip',
        submittedAt: '5 Jul 2026, 04:30 PM',
    },
    {
        id: 'AP-002', type: 'overtime', status: 'pending',
        applicant: 'Siti Mariam', department: 'Registry',
        summary: 'Event Support · 09 Jun 2026 · 6:00 PM - 9:00 PM · 3 hours',
        detail: 'Date: 09 Jun 2026\nTime: 18:00 - 21:00\nTotal hours: 3.0\nTask: Convocation setup and guest assistance',
        submittedAt: '5 Jul 2026, 10:22 AM',
    },
    {
        id: 'AP-003', type: 'claim', status: 'pending',
        applicant: 'Ravi Kumar', department: 'IT Services',
        summary: 'Panel Clinic Visit · RM 84.50 · Receipt attached',
        detail: 'Benefit type: Outpatient\nHospital: Klinik Mediviron\nAmount: RM 84.50\nDate: 03 Jul 2026\nReceipt: receipt-20260703.pdf',
        submittedAt: '4 Jul 2026, 09:15 AM',
    },
    {
        id: 'AP-004', type: 'training', status: 'pending',
        applicant: 'Dr. Amir Zain', department: 'Academic Affairs',
        summary: 'Leadership Workshop · 24 Jun 2026 · External · RM 1,200',
        detail: 'Course: Leadership Workshop\nProvider: Centre for Leadership Excellence\nLocation: Kuala Lumpur Convention Centre\nAmount: RM 1,200.00\nPay type: Company-sponsored',
        submittedAt: '3 Jul 2026, 02:00 PM',
    },
    {
        id: 'AP-005', type: 'leave', status: 'approved',
        applicant: 'Melissa Wong', department: 'Finance',
        summary: 'Medical Leave · 02 Jul 2026 · 1 day',
        detail: 'Leave type: Medical Leave\nDuration: 1 full day\nMC attached: mc-20260702.pdf',
        submittedAt: '2 Jul 2026, 08:00 AM',
        decidedAt: '2 Jul 2026, 11:30 AM',
        decidedBy: 'Aiman Hakim',
        remarks: 'Approved — MC verified.',
    },
    {
        id: 'AP-006', type: 'overtime', status: 'rejected',
        applicant: 'Lim Wei', department: 'IT Services',
        summary: 'System Maintenance · 28 Jun 2026 · 4 hours',
        detail: 'Date: 28 Jun 2026\nTime: 22:00 - 02:00\nTotal hours: 4.0\nTask: Server migration',
        submittedAt: '27 Jun 2026, 03:00 PM',
        decidedAt: '28 Jun 2026, 09:00 AM',
        decidedBy: 'Aiman Hakim',
        remarks: 'Rejected — overtime not pre-approved. Please apply in advance.',
    },
]);

const filter = ref<'all' | 'pending' | 'decided'>('all');
const typeFilter = ref<'all' | ApprovalType>('all');

const filtered = computed(() => {
    return approvals.value.filter(a => {
        if (filter.value === 'pending' && a.status !== 'pending') return false;
        if (filter.value === 'decided' && a.status === 'pending') return false;
        if (typeFilter.value !== 'all' && a.type !== typeFilter.value) return false;
        return true;
    });
});

const pendingCount = computed(() => approvals.value.filter(a => a.status === 'pending').length);
const approvedCount = computed(() => approvals.value.filter(a => a.status === 'approved').length);
const rejectedCount = computed(() => approvals.value.filter(a => a.status === 'rejected').length);

const stats = [
    { label: 'Pending', value: String(pendingCount.value), helper: 'Awaiting decision', tone: 'amber' as const },
    { label: 'Approved', value: String(approvedCount.value), helper: 'This period', tone: 'emerald' as const },
    { label: 'Rejected', value: String(rejectedCount.value), helper: 'This period', tone: 'rose' as const },
    { label: 'Total Processed', value: String(approvals.value.length), helper: 'All records', tone: 'blue' as const },
];

/* ---- Decision dialog ---- */
const decisionDialog = ref(false);
const decisionItem = ref<ApprovalItem | null>(null);
const decisionAction = ref<'approve' | 'reject'>('approve');
const decisionRemarks = ref('');

const TYPE_ICON: Record<ApprovalType, typeof Clock> = {
    leave: CalendarClock,
    overtime: Clock,
    claim: FileText,
    training: GraduationCap,
};

const TYPE_TONE: Record<ApprovalType, string> = {
    leave: 'bg-blue-100 text-blue-600',
    overtime: 'bg-amber-100 text-amber-600',
    claim: 'bg-emerald-100 text-emerald-600',
    training: 'bg-violet-100 text-violet-600',
};

function getTypeIcon(type: ApprovalType) {
    return TYPE_ICON[type] ?? Clock;
}

function getTypeIconClass(type: ApprovalType) {
    return TYPE_TONE[type] ?? TYPE_TONE.overtime;
}

function openDecision(item: ApprovalItem, action: 'approve' | 'reject') {
    decisionItem.value = item;
    decisionAction.value = action;
    decisionRemarks.value = '';
    decisionDialog.value = true;
}

function confirmDecision() {
    if (!decisionItem.value) return;
    const item = approvals.value.find(a => a.id === decisionItem.value!.id);
    if (item) {
        item.status = decisionAction.value === 'approve' ? 'approved' : 'rejected';
        item.decidedAt = '6 Jul 2026, 10:00 AM';
        item.decidedBy = 'Hana Abdullah';
        item.remarks = decisionRemarks.value || (decisionAction.value === 'approve' ? 'Approved.' : 'Rejected.');
    }
    decisionDialog.value = false;
}
</script>

<template>
    <HRMSLayout title="Approval Queue">
        <PageHeader
            eyebrow="Approvals"
            title="Approval Queue"
            description="Review staff requests and record decisions with clear status, evidence, and history."
            primary-action="Approve Selected"
        />

        <section class="grid gap-4 md:grid-cols-4">
            <StatCard
                v-for="stat in stats"
                :key="stat.label"
                v-bind="stat"
            />
        </section>

        <section class="mt-6 rounded-2xl border border-slate-200 bg-white shadow-sm">
            <!-- Filter bar -->
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 p-5">
                <div class="flex flex-wrap gap-2">
                    <Button
                        v-for="opt in [
                            { val: 'all', label: 'All' },
                            { val: 'pending', label: 'Pending' },
                            { val: 'decided', label: 'Decided' },
                        ]"
                        :key="opt.val"
                        :variant="filter === opt.val ? 'default' : 'outline'"
                        size="sm"
                        @click="filter = opt.val as any"
                    >{{ opt.label }}</Button>

                    <span class="mx-1 text-slate-200">|</span>

                    <Button
                        v-for="opt in [
                            { val: 'all', label: 'All Types' },
                            { val: 'leave', label: 'Leave' },
                            { val: 'overtime', label: 'Overtime' },
                            { val: 'claim', label: 'Claims' },
                            { val: 'training', label: 'Training' },
                        ]"
                        :key="opt.val"
                        :variant="typeFilter === opt.val ? 'secondary' : 'ghost'"
                        size="sm"
                        @click="typeFilter = opt.val as any"
                    >{{ opt.label }}</Button>
                </div>
            </div>

            <!-- List -->
            <div class="divide-y divide-slate-100">
                <div
                    v-for="item in filtered"
                    :key="item.id"
                    class="p-5"
                >
                    <div class="flex items-start gap-4">
                        <!-- Type icon -->
                        <div class="flex size-11 shrink-0 items-center justify-center rounded-xl"
                             :class="getTypeIconClass(item.type)">
                            <component :is="getTypeIcon(item.type)" class="size-5" />
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <p class="font-semibold text-slate-950">{{ item.applicant }}</p>
                                        <span class="text-xs text-slate-400">·</span>
                                        <p class="text-sm text-slate-500">{{ item.department }}</p>
                                    </div>
                                    <p class="mt-0.5 text-sm font-medium text-slate-700">{{ item.summary }}</p>
                                    <p class="mt-0.5 text-xs text-slate-400">Submitted: {{ item.submittedAt }}</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <StatusPill
                                        v-if="item.status === 'pending'"
                                        tone="yellow"
                                    >Pending</StatusPill>
                                    <StatusPill
                                        v-else-if="item.status === 'approved'"
                                        tone="green"
                                    >Approved</StatusPill>
                                    <StatusPill
                                        v-else
                                        tone="red"
                                    >Rejected</StatusPill>
                                </div>
                            </div>

                            <!-- Detail preview -->
                            <div class="mt-3 rounded-xl bg-slate-50 p-3">
                                <pre class="whitespace-pre-wrap font-sans text-sm text-slate-600">{{ item.detail }}</pre>
                            </div>

                            <!-- Decision info for decided items -->
                            <div v-if="item.status !== 'pending'" class="mt-3 flex items-start gap-2 text-sm">
                                <ArrowRight class="mt-0.5 size-3.5 shrink-0 text-slate-400" />
                                <div>
                                    <span class="font-medium text-slate-700">
                                        {{ item.status === 'approved' ? 'Approved' : 'Rejected' }}
                                    </span>
                                    <span class="text-slate-500"> by {{ item.decidedBy }} on {{ item.decidedAt }}</span>
                                    <p v-if="item.remarks" class="mt-0.5 text-slate-500">"{{ item.remarks }}"</p>
                                </div>
                            </div>

                            <!-- Action buttons for pending items -->
                            <div v-if="item.status === 'pending'" class="mt-3 flex gap-3">
                                <Button size="sm" @click="openDecision(item, 'approve')">
                                    <Check class="mr-1.5 size-3.5" /> Approve
                                </Button>
                                <Button size="sm" variant="outline" @click="openDecision(item, 'reject')">
                                    <X class="mr-1.5 size-3.5" /> Reject
                                </Button>
                                <Button size="sm" variant="ghost">View Details</Button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Empty state -->
                <div
                    v-if="filtered.length === 0"
                    class="flex flex-col items-center justify-center py-16 text-center"
                >
                    <div class="flex size-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                        <Check class="size-6" />
                    </div>
                    <p class="mt-4 font-semibold text-slate-900">No approvals in this view</p>
                    <p class="mt-1 text-sm text-slate-500">Try a different filter.</p>
                </div>
            </div>
        </section>

        <!-- Decision Dialog -->
        <Dialog v-model:open="decisionDialog">
            <DialogContent class="sm:max-w-[440px]">
                <DialogHeader>
                    <DialogTitle>
                        {{ decisionAction === 'approve' ? 'Approve' : 'Reject' }} Application
                    </DialogTitle>
                    <DialogDescription>
                        {{ decisionItem?.applicant }} — {{ decisionItem?.summary }}
                    </DialogDescription>
                </DialogHeader>

                <div class="space-y-4 py-2">
                    <div class="rounded-xl bg-slate-50 p-4 text-sm">
                        <div class="flex justify-between">
                            <span class="text-slate-500">Reference</span>
                            <span class="font-medium text-slate-900">{{ decisionItem?.id }}</span>
                        </div>
                        <div class="mt-2 flex justify-between">
                            <span class="text-slate-500">Submitted</span>
                            <span class="font-medium text-slate-900">{{ decisionItem?.submittedAt }}</span>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <Label for="remarks">Remarks (optional for approve, required for reject)</Label>
                        <Textarea
                            id="remarks"
                            v-model="decisionRemarks"
                            :placeholder="decisionAction === 'approve' ? 'Add any notes...' : 'Reason for rejection...'"
                            rows="3"
                        />
                    </div>
                </div>

                <DialogFooter>
                    <Button variant="outline" @click="decisionDialog = false">Cancel</Button>
                    <Button
                        :variant="decisionAction === 'approve' ? 'default' : 'destructive'"
                        @click="confirmDecision"
                        :disabled="decisionAction === 'reject' && !decisionRemarks"
                    >
                        <Check v-if="decisionAction === 'approve'" class="mr-1.5 size-3.5" />
                        <X v-else class="mr-1.5 size-3.5" />
                        Confirm {{ decisionAction === 'approve' ? 'Approval' : 'Rejection' }}
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </HRMSLayout>
</template>
