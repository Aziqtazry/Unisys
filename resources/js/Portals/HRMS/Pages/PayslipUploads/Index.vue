<script setup lang="ts">
import HRMSLayout from '../../Layouts/HRMSLayout.vue';
import {
    Select, SelectContent, SelectItem, SelectTrigger, SelectValue,
} from '@/Shared/Components/ui/select';
import PageHeader from '../../Components/PageHeader.vue';
import StatCard from '../../Components/StatCard.vue';
import StatusPill from '../../Components/StatusPill.vue';
import { ref } from 'vue';

const selectedPeriod = ref('2026-06');

const uploadBatches = [
    { month: 'May 2026', file: 'may-2026-payslips.zip', uploadedBy: 'Hana Abdullah', employees: 248, matched: 246, issues: 2, status: 'Needs Review', tone: 'yellow' as const },
    { month: 'Apr 2026', file: 'apr-2026-payslips.zip', uploadedBy: 'Hana Abdullah', employees: 248, matched: 248, issues: 0, status: 'Published', tone: 'green' as const },
    { month: 'Mar 2026', file: 'mar-2026-payslips.zip', uploadedBy: 'Aiman Hakim', employees: 246, matched: 246, issues: 0, status: 'Published', tone: 'green' as const },
];
</script>

<template>
    <HRMSLayout title="Payslip Uploads">
        <PageHeader eyebrow="People" title="Payslip Uploads" description="HR uploads monthly payslips for all employees." primary-action="Upload Payslips" />

        <section class="grid gap-4 md:grid-cols-4">
            <StatCard label="Latest Batch" value="May 2026" helper="Pending HR review" tone="amber" />
            <StatCard label="Payslips Matched" value="246" helper="Out of 248 employees" tone="blue" />
            <StatCard label="Issues" value="2" helper="Need employee matching" tone="rose" />
            <StatCard label="Published" value="2" helper="Completed monthly batches" tone="emerald" />
        </section>

        <section class="mt-6 grid gap-6 xl:grid-cols-[0.78fr_1fr]">
            <aside class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="font-bold text-slate-950">Upload monthly payslips</h2>
                <div class="mt-5 space-y-4">
                    <Select v-model="selectedPeriod"><SelectTrigger class="w-full"><SelectValue placeholder="Select period" /></SelectTrigger><SelectContent><SelectItem value="2026-06">Jun 2026</SelectItem><SelectItem value="2026-05">May 2026</SelectItem><SelectItem value="2026-04">Apr 2026</SelectItem></SelectContent></Select>
                    <input class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none ring-blue-100 placeholder:text-slate-400 focus:ring-4" placeholder="Batch name" />
                    <label class="flex min-h-36 cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50 px-5 py-8 text-center hover:border-blue-300 hover:bg-blue-50">
                        <span class="font-semibold text-slate-900">Drop ZIP/PDF batch here</span>
                        <span class="mt-1 text-sm text-slate-500">Match files by staff number or employee ID</span>
                        <input class="sr-only" type="file" />
                    </label>
                    <button class="w-full rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700" type="button">Upload and Match Employees</button>
                </div>
            </aside>

            <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 p-5">
                    <h2 class="font-bold text-slate-950">Upload batches</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-5 py-3">Month</th>
                                <th class="px-5 py-3">File</th>
                                <th class="px-5 py-3">Uploaded By</th>
                                <th class="px-5 py-3">Matched</th>
                                <th class="px-5 py-3">Issues</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="batch in uploadBatches" :key="batch.month" class="hover:bg-slate-50">
                                <td class="px-5 py-4 font-semibold text-slate-950">{{ batch.month }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ batch.file }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ batch.uploadedBy }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ batch.matched }}/{{ batch.employees }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ batch.issues }}</td>
                                <td class="px-5 py-4"><StatusPill :tone="batch.tone">{{ batch.status }}</StatusPill></td>
                                <td class="px-5 py-4 text-right"><button class="font-semibold text-blue-700 hover:text-blue-800" type="button">Review</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
        </section>
    </HRMSLayout>
</template>
