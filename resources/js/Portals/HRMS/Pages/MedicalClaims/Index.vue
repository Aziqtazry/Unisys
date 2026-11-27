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

type Claim = {
    category: string;
    date: string;
    provider: string;
    amount: string;
    status: string;
    tone: 'yellow' | 'green' | 'red' | 'blue';
};

const claims = ref<Claim[]>([
    { category: 'Panel Clinic Visit', date: '04 Jun 2026', provider: 'Klinik Seri Murni', amount: 'RM 84.50', status: 'Pending', tone: 'yellow' },
    { category: 'Medication Reimbursement', date: '18 May 2026', provider: 'Guardian Pharmacy', amount: 'RM 38.00', status: 'Approved', tone: 'green' },
    { category: 'Specialist Consultation', date: '09 May 2026', provider: 'KPJ Specialist', amount: 'RM 120.00', status: 'Action Needed', tone: 'red' },
]);

const checklist = ['Receipt or invoice uploaded', 'Clinic/provider selected or entered', 'Entitlement balance checked before HR verification'];

const benefitTypes = ['Outpatient', 'Dental', 'Optical', 'Specialist Consultation', 'Medication', 'Hospitalization'];
const hospitals = ['Klinik Seri Murni', 'KPJ Specialist', 'Hospital Canselor Tuanku Muhriz', 'Guardian Pharmacy', 'Other provider'];
const patients = ['Self', 'Spouse', 'Child', 'Parent'];

const annualEntitlement = 1200;
const remainingBalance = ref(842);

// --- Apply dialog ---
const applyOpen = ref(false);
const form = ref({
    benefitType: 'Outpatient',
    treatmentDate: '',
    hospital: 'Klinik Seri Murni',
    hospitalOther: '',
    patient: 'Self',
    amount: null as number | null,
    applyGL: false,
    remarks: '',
    receiptName: null as string | null,
    mcName: null as string | null,
});

const amountWarning = computed(() => {
    if (!form.value.amount) return null;
    if (form.value.amount > remainingBalance.value) {
        return `Amount exceeds remaining balance of RM ${remainingBalance.value.toFixed(2)}. Claim will be flagged for HR review.`;
    }
    return null;
});

const canSubmit = computed(() => {
    return form.value.benefitType &&
        form.value.treatmentDate &&
        form.value.patient &&
        form.value.amount && form.value.amount > 0 &&
        form.value.receiptName &&
        (form.value.hospital !== 'Other provider' || form.value.hospitalOther.trim().length > 0);
});

function onFileChange(field: 'receiptName' | 'mcName') {
    return (event: Event) => {
        const input = event.target as HTMLInputElement;
        form.value[field] = input.files?.[0]?.name ?? null;
    };
}

function submitApplication() {
    claims.value.unshift({
        category: form.value.benefitType === 'Outpatient' ? 'Panel Clinic Visit' : form.value.benefitType,
        date: new Date(form.value.treatmentDate).toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' }),
        provider: form.value.hospital === 'Other provider' ? form.value.hospitalOther : form.value.hospital,
        amount: `RM ${form.value.amount!.toFixed(2)}`,
        status: 'Pending',
        tone: 'yellow',
    });
    applyOpen.value = false;
    form.value = { benefitType: 'Outpatient', treatmentDate: '', hospital: 'Klinik Seri Murni', hospitalOther: '', patient: 'Self', amount: null, applyGL: false, remarks: '', receiptName: null, mcName: null };
}
</script>

<template>
    <HRMSLayout title="My Medical Claims">
        <PageHeader eyebrow="Workspace" title="My Medical Claims" description="Employee self-service medical claims." primary-action="Submit Medical Claim" @primary-action="applyOpen = true" />

        <section class="grid gap-4 md:grid-cols-4">
            <StatCard label="Annual Entitlement" value="RM 1,200" helper="eligible amount" tone="blue" />
            <StatCard label="Remaining" :value="`RM ${remainingBalance}`" helper="after approved claims" tone="emerald" />
            <StatCard label="Pending" value="RM 84.50" helper="awaiting HR check" tone="amber" />
            <StatCard label="Action Needed" value="1" helper="claim needs document" tone="rose" />
        </section>

        <section class="mt-6 grid gap-6 xl:grid-cols-[1.05fr_0.95fr]">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="font-bold text-slate-950">My claim history</h2>
                    <button class="text-sm font-semibold text-blue-700 hover:text-blue-800" type="button">View all</button>
                </div>

                <div class="mt-5 divide-y divide-slate-100">
                    <div v-for="claim in claims" :key="`${claim.category}-${claim.date}`" class="grid gap-3 py-4 md:grid-cols-[1fr_110px_110px_130px] md:items-center">
                        <div>
                            <p class="font-semibold text-slate-900">{{ claim.category }}</p>
                            <p class="text-xs text-slate-500">{{ claim.provider }} · {{ claim.date }}</p>
                        </div>
                        <p class="text-sm font-bold text-slate-900">{{ claim.amount }}</p>
                        <p class="text-sm text-slate-500">Receipt</p>
                        <StatusPill :tone="claim.tone">{{ claim.status }}</StatusPill>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-emerald-100 bg-emerald-50/70 p-6 shadow-sm">
                <h2 class="font-bold text-slate-950">Claim validation checklist</h2>
                <div class="mt-4 space-y-3">
                    <div v-for="item in checklist" :key="item" class="flex gap-3 rounded-xl bg-white p-4 text-sm text-slate-600">
                        <span class="mt-1 h-2 w-2 rounded-full bg-emerald-600" />
                        <span>{{ item }}</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Apply dialog -->
        <Dialog v-model:open="applyOpen">
            <DialogContent class="max-w-2xl">
                <DialogHeader>
                    <DialogTitle>Submit Medical Claim</DialogTitle>
                    <DialogDescription>Claims route to HR verification, then payroll/payment processing.</DialogDescription>
                </DialogHeader>

                <div class="space-y-4 py-2">
                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="space-y-2">
                            <Label>Benefit type</Label>
                            <Select v-model="form.benefitType">
                                <SelectTrigger class="w-full">
                                    <SelectValue placeholder="Select benefit type" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="t in benefitTypes" :key="t" :value="t">{{ t }}</SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                        <ModernDateField v-model="form.treatmentDate" label="Treatment date" />
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="space-y-2">
                            <Label>Hospital / clinic</Label>
                            <Select v-model="form.hospital">
                                <SelectTrigger class="w-full">
                                    <SelectValue placeholder="Select provider" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="h in hospitals" :key="h" :value="h">{{ h }}</SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                        <div v-if="form.hospital === 'Other provider'" class="space-y-2">
                            <Label for="mc-hospital-other">Provider name</Label>
                            <Input id="mc-hospital-other" v-model="form.hospitalOther" placeholder="Enter provider name" />
                        </div>
                        <div class="space-y-2">
                            <Label>Patient</Label>
                            <Select v-model="form.patient">
                                <SelectTrigger class="w-full">
                                    <SelectValue placeholder="Select patient" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="p in patients" :key="p" :value="p">{{ p }}</SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="space-y-2">
                            <Label for="mc-amount">Claim amount (RM)</Label>
                            <Input id="mc-amount" v-model.number="form.amount" type="number" min="0" step="0.01" placeholder="0.00" />
                            <p class="text-xs text-muted-foreground">Remaining balance: RM {{ remainingBalance.toFixed(2) }}</p>
                        </div>
                        <div class="flex items-end pb-1">
                            <label class="flex w-full items-center justify-between rounded-lg border p-3">
                                <span>
                                    <span class="text-sm font-medium">Apply Guarantee Letter</span>
                                    <span class="block text-xs text-muted-foreground">For panel hospitals — payment goes direct to provider.</span>
                                </span>
                                <input v-model="form.applyGL" type="checkbox" class="size-4 accent-primary" />
                            </label>
                        </div>
                    </div>

                    <p v-if="amountWarning" class="rounded-lg bg-amber-50 px-3 py-2 text-sm text-amber-700">{{ amountWarning }}</p>

                    <div class="space-y-2">
                        <Label for="mc-remarks">Diagnosis / remarks</Label>
                        <Textarea id="mc-remarks" v-model="form.remarks" class="min-h-20" placeholder="Brief treatment description for HR verification" />
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="space-y-2">
                            <Label for="mc-receipt">Receipt / invoice <span class="text-rose-600">*</span></Label>
                            <Input id="mc-receipt" type="file" class="h-auto border-dashed py-3" @change="onFileChange('receiptName')" />
                            <p v-if="form.receiptName" class="flex items-center gap-1.5 text-xs text-muted-foreground">
                                <Paperclip class="size-3" /> {{ form.receiptName }}
                            </p>
                        </div>
                        <div class="space-y-2">
                            <Label for="mc-cert">Medical certificate <span class="text-xs text-muted-foreground">(optional)</span></Label>
                            <Input id="mc-cert" type="file" class="h-auto border-dashed py-3" @change="onFileChange('mcName')" />
                            <p v-if="form.mcName" class="flex items-center gap-1.5 text-xs text-muted-foreground">
                                <Paperclip class="size-3" /> {{ form.mcName }}
                            </p>
                        </div>
                    </div>
                </div>

                <DialogFooter>
                    <Button variant="outline" @click="applyOpen = false">Cancel</Button>
                    <Button :disabled="!canSubmit" @click="submitApplication">Submit Claim</Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </HRMSLayout>
</template>
