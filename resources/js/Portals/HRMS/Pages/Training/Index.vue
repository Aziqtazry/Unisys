<script setup lang="ts">
import HRMSLayout from '../../Layouts/HRMSLayout.vue';
import ModernDateField from '../../Components/ModernDateField.vue';
import PageHeader from '../../Components/PageHeader.vue';
import StatCard from '../../Components/StatCard.vue';
import StatusPill from '../../Components/StatusPill.vue';
import { computed, ref } from 'vue';
import { Paperclip } from '@lucide/vue';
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

type TrainingItem = {
    title: string;
    provider: string;
    date: string;
    mode: string;
    status: string;
    tone: 'yellow' | 'green' | 'blue' | 'red';
};

const trainingItems = ref<TrainingItem[]>([
    { title: 'Leadership Essentials', provider: 'HRD Corp', date: '20 Jun 2026', mode: 'External', status: 'Pending Approval', tone: 'yellow' },
    { title: 'Data Protection Awareness', provider: 'Internal HR', date: '18 May 2026', mode: 'Internal', status: 'Completed', tone: 'green' },
    { title: 'Vue 3 Workshop', provider: 'Tech Academy', date: '02 May 2026', mode: 'External', status: 'Certificate Review', tone: 'blue' },
]);

const checks = ['Supervisor confirms relevance to current assignment', 'Budget and training hours are checked by HR', 'Certificate upload closes the training record'];

const trainingTypes = ['External training', 'Internal training', 'Conference / seminar', 'Certification'];
const payTypes = ['Reimbursement', 'Advance', 'Self-funded'];

const annualAllowance = 2500;
const remainingAllowance = ref(1750);

// --- Apply dialog ---
const applyOpen = ref(false);
const form = ref({
    title: '',
    trainingType: 'External training',
    provider: '',
    location: '',
    startDate: '',
    endDate: '',
    hours: null as number | null,
    cost: null as number | null,
    payType: 'Reimbursement',
    objective: '',
    documentName: null as string | null,
});

const costWarning = computed(() => {
    if (!form.value.cost || form.value.payType === 'Self-funded') return null;
    if (form.value.cost > remainingAllowance.value) {
        return `Cost exceeds remaining allowance of RM ${remainingAllowance.value.toFixed(2)}. Request will be flagged for HR review.`;
    }
    return null;
});

const canSubmit = computed(() => {
    return form.value.title.trim().length >= 3 &&
        form.value.provider.trim().length >= 2 &&
        form.value.startDate &&
        form.value.endDate &&
        form.value.endDate >= form.value.startDate &&
        form.value.objective.trim().length >= 10;
});

function onFileChange(event: Event) {
    const input = event.target as HTMLInputElement;
    form.value.documentName = input.files?.[0]?.name ?? null;
}

function submitApplication() {
    const start = new Date(form.value.startDate);
    trainingItems.value.unshift({
        title: form.value.title,
        provider: form.value.provider,
        date: start.toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' }),
        mode: form.value.trainingType.startsWith('Internal') ? 'Internal' : 'External',
        status: 'Pending Approval',
        tone: 'yellow',
    });
    applyOpen.value = false;
    form.value = { title: '', trainingType: 'External training', provider: '', location: '', startDate: '', endDate: '', hours: null, cost: null, payType: 'Reimbursement', objective: '', documentName: null };
}
</script>

<template>
    <HRMSLayout title="My Training">
        <PageHeader eyebrow="Workspace" title="My Training" description="Employee self-service training requests." primary-action="Apply Training" @primary-action="applyOpen = true" />

        <section class="grid gap-4 md:grid-cols-4">
            <StatCard label="Training Hours" value="18" helper="completed this year" tone="blue" />
            <StatCard label="Target" value="40" helper="annual hours" tone="emerald" />
            <StatCard label="Pending" value="1" helper="awaiting approval" tone="amber" />
            <StatCard label="Certificates" value="2" helper="uploaded records" tone="rose" />
        </section>

        <section class="mt-6 grid gap-6 xl:grid-cols-[1.05fr_0.95fr]">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="font-bold text-slate-950">My training records</h2>
                    <button class="text-sm font-semibold text-blue-700 hover:text-blue-800" type="button">View all</button>
                </div>

                <div class="mt-5 divide-y divide-slate-100">
                    <div v-for="item in trainingItems" :key="`${item.title}-${item.date}`" class="grid gap-3 py-4 md:grid-cols-[1fr_120px_90px_150px] md:items-center">
                        <div>
                            <p class="font-semibold text-slate-900">{{ item.title }}</p>
                            <p class="text-xs text-slate-500">{{ item.provider }} · {{ item.date }}</p>
                        </div>
                        <p class="text-sm text-slate-600">{{ item.mode }}</p>
                        <p class="text-sm font-medium text-slate-700">8 hours</p>
                        <StatusPill :tone="item.tone">{{ item.status }}</StatusPill>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-violet-100 bg-violet-50/70 p-6 shadow-sm">
                <h2 class="font-bold text-slate-950">Training workflow</h2>
                <div class="mt-4 space-y-3">
                    <div v-for="check in checks" :key="check" class="flex gap-3 rounded-xl bg-white p-4 text-sm text-slate-600">
                        <span class="mt-1 h-2 w-2 rounded-full bg-violet-600" />
                        <span>{{ check }}</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Apply dialog -->
        <Dialog v-model:open="applyOpen">
            <DialogContent class="max-w-2xl">
                <DialogHeader>
                    <DialogTitle>Apply Training</DialogTitle>
                    <DialogDescription>Requests route to your supervisor, then HR training budget review.</DialogDescription>
                </DialogHeader>

                <div class="space-y-4 py-2">
                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="space-y-2">
                            <Label for="tr-title">Training title</Label>
                            <Input id="tr-title" v-model="form.title" placeholder="e.g. Leadership Essentials" />
                        </div>
                        <div class="space-y-2">
                            <Label>Training type</Label>
                            <Select v-model="form.trainingType">
                                <SelectTrigger class="w-full">
                                    <SelectValue placeholder="Select type" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="t in trainingTypes" :key="t" :value="t">{{ t }}</SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="space-y-2">
                            <Label for="tr-provider">Provider / organizer</Label>
                            <Input id="tr-provider" v-model="form.provider" placeholder="e.g. HRD Corp" />
                        </div>
                        <div class="space-y-2">
                            <Label for="tr-location">Location</Label>
                            <Input id="tr-location" v-model="form.location" placeholder="e.g. Kuala Lumpur / Online" />
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-3">
                        <ModernDateField v-model="form.startDate" label="Start date" />
                        <ModernDateField v-model="form.endDate" label="End date" :min="form.startDate" />
                        <div class="space-y-2">
                            <Label for="tr-hours">Total hours</Label>
                            <Input id="tr-hours" v-model.number="form.hours" type="number" min="1" placeholder="8" />
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="space-y-2">
                            <Label for="tr-cost">Estimated cost (RM)</Label>
                            <Input id="tr-cost" v-model.number="form.cost" type="number" min="0" step="0.01" placeholder="0.00" />
                            <p v-if="form.payType !== 'Self-funded'" class="text-xs text-muted-foreground">
                                Remaining allowance: RM {{ remainingAllowance.toFixed(2) }}
                            </p>
                        </div>
                        <div class="space-y-2">
                            <Label>Pay type</Label>
                            <Select v-model="form.payType">
                                <SelectTrigger class="w-full">
                                    <SelectValue placeholder="Select pay type" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="p in payTypes" :key="p" :value="p">{{ p }}</SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                    </div>

                    <p v-if="costWarning" class="rounded-lg bg-amber-50 px-3 py-2 text-sm text-amber-700">{{ costWarning }}</p>

                    <div class="space-y-2">
                        <Label for="tr-objective">Training objective <span class="text-xs text-muted-foreground">(min 10 characters)</span></Label>
                        <Textarea id="tr-objective" v-model="form.objective" class="min-h-24" placeholder="Explain how this training supports your current role" />
                    </div>

                    <div class="space-y-2">
                        <Label for="tr-doc">Brochure / quotation <span class="text-xs text-muted-foreground">(optional)</span></Label>
                        <Input id="tr-doc" type="file" class="h-auto border-dashed py-3" @change="onFileChange" />
                        <p v-if="form.documentName" class="flex items-center gap-1.5 text-xs text-muted-foreground">
                            <Paperclip class="size-3" /> {{ form.documentName }}
                        </p>
                    </div>

                    <div class="rounded-lg bg-muted p-3 text-sm text-muted-foreground">
                        Routing: You → Aiman Hakim (Supervisor) → HR training budget/record review
                    </div>
                </div>

                <DialogFooter>
                    <Button variant="outline" @click="applyOpen = false">Cancel</Button>
                    <Button :disabled="!canSubmit" @click="submitApplication">Submit Request</Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </HRMSLayout>
</template>
