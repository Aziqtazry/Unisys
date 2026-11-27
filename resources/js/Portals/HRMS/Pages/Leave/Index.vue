<script setup lang="ts">
import HRMSLayout from '../../Layouts/HRMSLayout.vue';
import ModernDateField from '../../Components/ModernDateField.vue';
import PageHeader from '../../Components/PageHeader.vue';
import StatCard from '../../Components/StatCard.vue';
import StatusPill from '../../Components/StatusPill.vue';
import { computed, ref } from 'vue';
import { Paperclip } from '@lucide/vue';
import { Button } from '@/Shared/Components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/Shared/Components/ui/card';
import { Input } from '@/Shared/Components/ui/input';
import { Label } from '@/Shared/Components/ui/label';
import { Textarea } from '@/Shared/Components/ui/textarea';
import {
    Select, SelectContent, SelectItem, SelectTrigger, SelectValue,
} from '@/Shared/Components/ui/select';
import {
    Dialog, DialogContent, DialogDescription, DialogFooter,
    DialogHeader, DialogTitle,
} from '@/Shared/Components/ui/dialog';

const balances = [
    { label: 'Annual Leave', value: '12.5', helper: 'days available', tone: 'blue' as const },
    { label: 'Medical Leave', value: '13', helper: 'days available', tone: 'emerald' as const },
    { label: 'Emergency Leave', value: '2', helper: 'used this year', tone: 'amber' as const },
    { label: 'Pending', value: '1', helper: 'waiting approval', tone: 'rose' as const },
];

type LeaveApplication = {
    type: string;
    period: string;
    duration: string;
    approver: string;
    status: string;
    tone: 'yellow' | 'green' | 'red' | 'blue';
};

const applications = ref<LeaveApplication[]>([
    { type: 'Annual Leave', period: '10 Jun 2026 - 12 Jun 2026', duration: '3 days', approver: 'Aiman Hakim', status: 'Pending Approval', tone: 'yellow' },
    { type: 'Medical Leave', period: '02 Jun 2026', duration: '1 day', approver: 'HR verified', status: 'Approved', tone: 'green' },
    { type: 'Emergency Leave', period: '22 May 2026', duration: '1 day', approver: 'Aiman Hakim', status: 'Rejected', tone: 'red' },
]);

const policyChecks = ['Enough balance for selected leave type', 'No clash with public holiday or existing leave', 'Routes to supervisor from current assignment context'];

const leaveTypes = [
    { name: 'Annual Leave', balance: 12.5, requiresDocument: false, minDaysAhead: 3 },
    { name: 'Medical Leave', balance: 13, requiresDocument: true, minDaysAhead: 0 },
    { name: 'Emergency Leave', balance: null, requiresDocument: false, minDaysAhead: 0 },
    { name: 'Unpaid Leave', balance: null, requiresDocument: false, minDaysAhead: 7 },
];

// --- Apply dialog ---
const applyOpen = ref(false);
const form = ref({
    leaveType: 'Annual Leave',
    durationType: 'Full day',
    startDate: '',
    endDate: '',
    coveringOfficer: '',
    reason: '',
    attachmentName: null as string | null,
});

const selectedLeaveType = computed(() => leaveTypes.find(t => t.name === form.value.leaveType));

const calculatedDays = computed(() => {
    if (!form.value.startDate || !form.value.endDate) return 0;
    const start = new Date(form.value.startDate);
    const end = new Date(form.value.endDate);
    if (end < start) return 0;
    let count = 0;
    const d = new Date(start);
    while (d <= end) {
        if (d.getDay() !== 0 && d.getDay() !== 6) count++;
        d.setDate(d.getDate() + 1);
    }
    return form.value.durationType === 'Full day' ? count : count * 0.5;
});

const balanceWarning = computed(() => {
    const lt = selectedLeaveType.value;
    if (!lt || lt.balance === null || calculatedDays.value === 0) return null;
    if (calculatedDays.value > lt.balance) {
        return `Insufficient balance — ${lt.balance} days available, ${calculatedDays.value} requested.`;
    }
    return null;
});

const canSubmit = computed(() => {
    return form.value.leaveType &&
        form.value.startDate &&
        form.value.endDate &&
        calculatedDays.value > 0 &&
        form.value.reason.trim().length >= 10 &&
        (!selectedLeaveType.value?.requiresDocument || form.value.attachmentName);
});

function onFileChange(event: Event) {
    const input = event.target as HTMLInputElement;
    form.value.attachmentName = input.files?.[0]?.name ?? null;
}

function formatPeriod(): string {
    const opts: Intl.DateTimeFormatOptions = { day: 'numeric', month: 'short', year: 'numeric' };
    const start = new Date(form.value.startDate).toLocaleDateString('en-GB', opts);
    const end = new Date(form.value.endDate).toLocaleDateString('en-GB', opts);
    return start === end ? start : `${start} - ${end}`;
}

function submitApplication() {
    const days = calculatedDays.value;
    applications.value.unshift({
        type: form.value.leaveType,
        period: formatPeriod(),
        duration: `${days} day${days === 1 ? '' : 's'}`,
        approver: 'Aiman Hakim',
        status: 'Pending Approval',
        tone: 'yellow',
    });
    applyOpen.value = false;
    form.value = { leaveType: 'Annual Leave', durationType: 'Full day', startDate: '', endDate: '', coveringOfficer: '', reason: '', attachmentName: null };
}
</script>

<template>
    <HRMSLayout title="My Leave">
        <PageHeader eyebrow="Workspace" title="My Leave" description="Employee self-service leave area." primary-action="Apply Leave" @primary-action="applyOpen = true" />

        <section class="grid gap-4 md:grid-cols-4">
            <StatCard v-for="balance in balances" :key="balance.label" v-bind="balance" />
        </section>

        <section class="mt-6 grid gap-6 xl:grid-cols-[1.05fr_0.95fr]">
            <Card>
                <CardHeader class="flex-row items-center justify-between gap-3 space-y-0">
                    <CardTitle>Recent leave applications</CardTitle>
                    <Button variant="ghost" size="sm" type="button">View all</Button>
                </CardHeader>
                <CardContent>
                    <div class="divide-y divide-border">
                        <div v-for="item in applications" :key="`${item.type}-${item.period}`" class="grid gap-3 py-4 md:grid-cols-[1fr_1fr_80px_150px] md:items-center">
                            <div>
                                <p class="font-semibold text-card-foreground">{{ item.type }}</p>
                                <p class="text-xs text-muted-foreground">Approver: {{ item.approver }}</p>
                            </div>
                            <p class="text-sm text-muted-foreground">{{ item.period }}</p>
                            <p class="text-sm font-medium text-foreground/80">{{ item.duration }}</p>
                            <StatusPill :tone="item.tone">{{ item.status }}</StatusPill>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <Card class="border-primary/15 bg-primary/5">
                <CardHeader>
                    <CardTitle>Before you submit</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="space-y-3">
                        <div v-for="check in policyChecks" :key="check" class="flex gap-3 rounded-lg bg-background p-4 text-sm text-muted-foreground">
                            <span class="mt-1 h-2 w-2 rounded-full bg-primary" />
                            <span>{{ check }}</span>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </section>

        <!-- Apply dialog -->
        <Dialog v-model:open="applyOpen">
            <DialogContent class="max-w-2xl">
                <DialogHeader>
                    <DialogTitle>Apply Leave</DialogTitle>
                    <DialogDescription>Submit a leave application for supervisor and HR approval.</DialogDescription>
                </DialogHeader>

                <div class="space-y-4 py-2">
                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="space-y-2">
                            <Label for="lv-type">Leave type</Label>
                            <Select v-model="form.leaveType">
                                <SelectTrigger id="lv-type" class="w-full">
                                    <SelectValue placeholder="Select leave type" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="lt in leaveTypes" :key="lt.name" :value="lt.name">{{ lt.name }}</SelectItem>
                                </SelectContent>
                            </Select>
                            <p class="text-xs text-muted-foreground">
                                <span v-if="selectedLeaveType?.balance !== null && selectedLeaveType?.balance !== undefined">
                                    Balance: {{ selectedLeaveType.balance }} days
                                </span>
                                <span v-else>No balance limit</span>
                                <span v-if="selectedLeaveType?.requiresDocument"> · Document required</span>
                            </p>
                        </div>
                        <div class="space-y-2">
                            <Label for="lv-duration">Duration type</Label>
                            <Select v-model="form.durationType">
                                <SelectTrigger id="lv-duration" class="w-full">
                                    <SelectValue placeholder="Select duration" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="Full day">Full day</SelectItem>
                                    <SelectItem value="Half day - morning">Half day - morning</SelectItem>
                                    <SelectItem value="Half day - afternoon">Half day - afternoon</SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <ModernDateField v-model="form.startDate" label="Start date" />
                        <ModernDateField v-model="form.endDate" label="End date" :min="form.startDate" />
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="space-y-2">
                            <Label>Calculated days (working days)</Label>
                            <Input :value="calculatedDays > 0 ? `${calculatedDays} days` : '—'" class="bg-muted text-muted-foreground" readonly />
                        </div>
                        <div class="space-y-2">
                            <Label for="lv-cover">Covering officer (optional)</Label>
                            <Select v-model="form.coveringOfficer">
                                <SelectTrigger id="lv-cover" class="w-full">
                                    <SelectValue placeholder="None" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="none">None</SelectItem>
                                    <SelectItem value="Siti Mariam">Siti Mariam</SelectItem>
                                    <SelectItem value="Daniel Tan">Daniel Tan</SelectItem>
                                    <SelectItem value="Nur Aisyah">Nur Aisyah</SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                    </div>

                    <p v-if="balanceWarning" class="rounded-lg bg-rose-50 px-3 py-2 text-sm text-rose-700">{{ balanceWarning }}</p>

                    <div class="space-y-2">
                        <Label for="lv-reason">Reason <span class="text-xs text-muted-foreground">(min 10 characters)</span></Label>
                        <Textarea id="lv-reason" v-model="form.reason" class="min-h-24" placeholder="Brief reason for leave" />
                    </div>

                    <div class="space-y-2">
                        <Label for="lv-attach">
                            Attachment
                            <span v-if="selectedLeaveType?.requiresDocument" class="text-rose-600">*</span>
                            <span v-else class="text-xs text-muted-foreground">(optional)</span>
                        </Label>
                        <Input id="lv-attach" type="file" class="h-auto border-dashed py-3" @change="onFileChange" />
                        <p v-if="form.attachmentName" class="flex items-center gap-1.5 text-xs text-muted-foreground">
                            <Paperclip class="size-3" /> {{ form.attachmentName }}
                        </p>
                    </div>

                    <div class="rounded-lg bg-muted p-3 text-sm text-muted-foreground">
                        Routing: You → Aiman Hakim (Supervisor) → HR verification
                    </div>
                </div>

                <DialogFooter>
                    <Button variant="outline" @click="applyOpen = false">Cancel</Button>
                    <Button :disabled="!canSubmit" @click="submitApplication">Submit Application</Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </HRMSLayout>
</template>
