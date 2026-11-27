<script setup lang="ts">
import HRMSLayout from '../../Layouts/HRMSLayout.vue';
import ModernDateField from '../../Components/ModernDateField.vue';
import ModernTimeField from '../../Components/ModernTimeField.vue';
import PageHeader from '../../Components/PageHeader.vue';
import StatCard from '../../Components/StatCard.vue';
import StatusPill from '../../Components/StatusPill.vue';
import { computed, ref } from 'vue';
import { Plus, Trash2 } from '@lucide/vue';
import { Button } from '@/Shared/Components/ui/button';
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

type OTItem = {
    date: string;
    time: string;
    reason: string;
    hours: string;
    status: string;
    tone: 'green' | 'yellow' | 'blue' | 'red';
};

const overtimeItems = ref<OTItem[]>([
    { date: '09 Jun 2026', time: '6:00 PM - 9:00 PM', reason: 'Admission data cleanup', hours: '3.0', status: 'Approved', tone: 'green' },
    { date: '14 Jun 2026', time: '9:00 AM - 1:00 PM', reason: 'Weekend registration support', hours: '4.0', status: 'Pending', tone: 'yellow' },
    { date: '28 May 2026', time: '7:00 PM - 10:00 PM', reason: 'Payroll verification', hours: '3.0', status: 'Paid', tone: 'blue' },
]);

const checks = ['Confirms employee is allowed overtime', 'Compares requested hours against shift rule', 'Routes to supervisor before HR payroll validation'];

type OTEntry = {
    id: number;
    date: string;
    otType: string;
    task: string;
    timeStart: string;
    timeEnd: string;
};

const otTypes = [
    { name: 'Normal working day', rate: '1.5x hourly', maxHours: 4 },
    { name: 'Rest day / weekend', rate: '2.0x hourly', maxHours: 8 },
    { name: 'Public holiday', rate: '3.0x hourly', maxHours: 8 },
];

// --- Apply dialog ---
const applyOpen = ref(false);
let entrySeq = 0;
const entries = ref<OTEntry[]>([]);
const minusOne = ref(false);

function entryHours(entry: OTEntry): number {
    if (!entry.timeStart || !entry.timeEnd) return 0;
    const [sh, sm] = entry.timeStart.split(':').map(Number);
    const [eh, em] = entry.timeEnd.split(':').map(Number);
    let hours = (eh * 60 + em - sh * 60 - sm) / 60;
    if (hours < 0) hours += 24;
    return Math.round(hours * 2) / 2;
}

const totalHours = computed(() => entries.value.reduce((sum, e) => sum + entryHours(e), 0));

const maxWarning = computed(() => {
    for (const e of entries.value) {
        const type = otTypes.find(t => t.name === e.otType);
        if (type && entryHours(e) > type.maxHours) {
            return `${type.name} is capped at ${type.maxHours} hours per entry.`;
        }
    }
    return null;
});

const canSubmit = computed(() => {
    return entries.value.length > 0 &&
        entries.value.every(e => e.date && e.task.trim().length >= 5 && e.timeStart && e.timeEnd && entryHours(e) > 0);
});

function openApply() {
    entries.value = [{ id: ++entrySeq, date: '', otType: 'Normal working day', task: '', timeStart: '', timeEnd: '' }];
    minusOne.value = false;
    applyOpen.value = true;
}

function addEntry() {
    entries.value.push({ id: ++entrySeq, date: '', otType: 'Normal working day', task: '', timeStart: '', timeEnd: '' });
}

function removeEntry(id: number) {
    entries.value = entries.value.filter(e => e.id !== id);
}

function formatDate(iso: string): string {
    return new Date(iso).toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' });
}

function formatTime(t: string): string {
    const [h, m] = t.split(':').map(Number);
    const suffix = h >= 12 ? 'PM' : 'AM';
    const hour = h % 12 === 0 ? 12 : h % 12;
    return `${hour}:${String(m).padStart(2, '0')} ${suffix}`;
}

function submitApplication() {
    const first = entries.value[0];
    overtimeItems.value.unshift({
        date: entries.value.length === 1 ? formatDate(first.date) : `${formatDate(first.date)} +${entries.value.length - 1} more`,
        time: `${formatTime(first.timeStart)} - ${formatTime(first.timeEnd)}`,
        reason: first.task,
        hours: totalHours.value.toFixed(1),
        status: 'Pending',
        tone: 'yellow',
    });
    applyOpen.value = false;
}
</script>

<template>
    <HRMSLayout title="My Overtime">
        <PageHeader eyebrow="Workspace" title="My Overtime" description="Employee self-service overtime requests." primary-action="Submit Overtime" @primary-action="openApply" />

        <section class="grid gap-4 md:grid-cols-4">
            <StatCard label="This Month" value="10.0" helper="hours submitted" tone="blue" />
            <StatCard label="Approved" value="6.0" helper="hours approved" tone="emerald" />
            <StatCard label="Pending" value="4.0" helper="hours awaiting action" tone="amber" />
            <StatCard label="Paid" value="3.0" helper="hours in payroll" tone="rose" />
        </section>

        <section class="mt-6 grid gap-6 xl:grid-cols-[1.05fr_0.95fr]">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="font-bold text-slate-950">My overtime history</h2>
                    <button class="text-sm font-semibold text-blue-700 hover:text-blue-800" type="button">View all</button>
                </div>

                <div class="mt-5 divide-y divide-slate-100">
                    <div v-for="item in overtimeItems" :key="`${item.date}-${item.time}`" class="grid gap-3 py-4 md:grid-cols-[110px_1fr_70px_120px] md:items-center">
                        <div>
                            <p class="font-semibold text-slate-900">{{ item.date }}</p>
                            <p class="text-xs text-slate-500">{{ item.time }}</p>
                        </div>
                        <p class="text-sm text-slate-600">{{ item.reason }}</p>
                        <p class="text-sm font-bold text-slate-900">{{ item.hours }}h</p>
                        <StatusPill :tone="item.tone">{{ item.status }}</StatusPill>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-amber-100 bg-amber-50/70 p-6 shadow-sm">
                <h2 class="font-bold text-slate-950">Overtime policy checks</h2>
                <div class="mt-4 space-y-3">
                    <div v-for="check in checks" :key="check" class="flex gap-3 rounded-xl bg-white p-4 text-sm text-slate-600">
                        <span class="mt-1 h-2 w-2 rounded-full bg-amber-500" />
                        <span>{{ check }}</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Apply dialog -->
        <Dialog v-model:open="applyOpen">
            <DialogContent class="max-w-3xl">
                <DialogHeader>
                    <DialogTitle>Submit Overtime</DialogTitle>
                    <DialogDescription>Add one or more overtime entries. Each entry routes to your supervisor, then HR payroll validation.</DialogDescription>
                </DialogHeader>

                <div class="space-y-4 py-2">
                    <div class="space-y-3">
                        <div v-for="(entry, index) in entries" :key="entry.id" class="space-y-3 rounded-lg border p-4">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-semibold">Entry {{ index + 1 }}</p>
                                <div class="flex items-center gap-3">
                                    <span class="text-xs text-muted-foreground">{{ entryHours(entry) }}h</span>
                                    <Button v-if="entries.length > 1" variant="ghost" size="icon-sm" title="Remove entry" @click="removeEntry(entry.id)">
                                        <Trash2 class="size-4 text-destructive" />
                                    </Button>
                                </div>
                            </div>
                            <div class="grid gap-3 md:grid-cols-2">
                                <ModernDateField v-model="entry.date" label="Date" />
                                <div class="space-y-1.5">
                                    <Label>Overtime type</Label>
                                    <Select v-model="entry.otType">
                                        <SelectTrigger class="w-full">
                                            <SelectValue placeholder="Select type" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem v-for="t in otTypes" :key="t.name" :value="t.name">{{ t.name }} ({{ t.rate }})</SelectItem>
                                        </SelectContent>
                                    </Select>
                                </div>
                            </div>
                            <div class="grid gap-3 md:grid-cols-2">
                                <ModernTimeField v-model="entry.timeStart" label="Start time" />
                                <ModernTimeField v-model="entry.timeEnd" label="End time" />
                            </div>
                            <div class="space-y-1.5">
                                <Label :for="`ot-task-${entry.id}`">Task performed <span class="text-xs text-muted-foreground">(min 5 characters)</span></Label>
                                <Textarea :id="`ot-task-${entry.id}`" v-model="entry.task" rows="2" placeholder="Describe the work done during overtime" />
                            </div>
                        </div>
                    </div>

                    <Button variant="outline" class="w-full" @click="addEntry">
                        <Plus class="size-4" /> Add Another Entry
                    </Button>

                    <p v-if="maxWarning" class="rounded-lg bg-rose-50 px-3 py-2 text-sm text-rose-700">{{ maxWarning }}</p>

                    <div class="flex items-center justify-between rounded-lg bg-muted px-4 py-3 text-sm">
                        <span class="font-medium">Total hours</span>
                        <span class="text-lg font-bold">{{ totalHours.toFixed(1) }}h</span>
                    </div>

                    <label class="flex items-center justify-between rounded-lg border p-3">
                        <span>
                            <span class="text-sm font-medium">Minus-one rule</span>
                            <span class="block text-xs text-muted-foreground">Deduct 1 hour for meal break on long sessions.</span>
                        </span>
                        <input v-model="minusOne" type="checkbox" class="size-4 accent-primary" />
                    </label>

                    <div class="rounded-lg bg-muted p-3 text-sm text-muted-foreground">
                        Routing: You → Aiman Hakim (Supervisor) → HR Payroll validation
                    </div>
                </div>

                <DialogFooter>
                    <Button variant="outline" @click="applyOpen = false">Cancel</Button>
                    <Button :disabled="!canSubmit" @click="submitApplication">Submit Overtime</Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </HRMSLayout>
</template>
