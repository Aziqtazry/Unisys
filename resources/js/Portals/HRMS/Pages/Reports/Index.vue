<script setup lang="ts">
import HRMSLayout from '../../Layouts/HRMSLayout.vue';
import {
    Select, SelectContent, SelectItem, SelectTrigger, SelectValue,
} from '@/Shared/Components/ui/select';
import PageHeader from '../../Components/PageHeader.vue';
import StatusPill from '../../Components/StatusPill.vue';
import { ref } from 'vue';

const categoryFilter = ref('all');
const formatFilter = ref('all');

const reports = [
    { no: 1, title: 'Report of Medical Claim and Invoice', category: 'Medical Claims', format: 'PDF / Excel', tone: 'green' as const },
    { no: 2, title: 'Report of Family Members (Qualitas)', category: 'Employee Profile', format: 'Excel', tone: 'blue' as const },
    { no: 3, title: 'Reporting Overtime', category: 'Overtime', format: 'PDF / Excel', tone: 'green' as const },
    { no: 4, title: 'Reporting of Gender', category: 'Demographic', format: 'Excel', tone: 'blue' as const },
    { no: 5, title: 'Reporting of Position Status', category: 'Position', format: 'Excel', tone: 'blue' as const },
    { no: 7, title: 'Reporting of Race, Religion and Nationality', category: 'Demographic', format: 'Excel', tone: 'blue' as const },
    { no: 8, title: 'Reporting of Category', category: 'Employee Category', format: 'Excel', tone: 'blue' as const },
    { no: 9, title: 'Reporting of Marital Status', category: 'Demographic', format: 'Excel', tone: 'blue' as const },
    { no: 10, title: 'Reporting of Faculty/Division', category: 'Organization', format: 'Excel', tone: 'blue' as const },
    { no: 11, title: 'Reporting of Contract Renewal', category: 'Contract', format: 'PDF / Excel', tone: 'yellow' as const },
    { no: 12, title: 'Reporting of Appointed Position', category: 'Position', format: 'Excel', tone: 'blue' as const },
    { no: 13, title: 'Reporting of Teaching Permit and APC Status', category: 'Compliance', format: 'PDF / Excel', tone: 'yellow' as const },
    { no: 14, title: 'Reporting of Birthday and Age', category: 'Employee Profile', format: 'Excel', tone: 'blue' as const },
    { no: 15, title: 'Report of Recruitment', category: 'Recruitment', format: 'PDF / Excel', tone: 'green' as const },
    { no: 16, title: 'Reporting of Training', category: 'Training', format: 'PDF / Excel', tone: 'green' as const },
    { no: 17, title: 'Report of Education', category: 'Employee Profile', format: 'Excel', tone: 'blue' as const },
    { no: 19, title: 'Reporting of Employment Pass Renewal', category: 'Compliance', format: 'PDF / Excel', tone: 'yellow' as const },
    { no: 20, title: 'Reporting of Attendance and Leave', category: 'Leave / Attendance', format: 'PDF / Excel', tone: 'green' as const },
    { no: 21, title: 'Reporting of Key Performance Indicator', category: 'Performance', format: 'PDF / Excel', tone: 'green' as const },
];
</script>

<template>
    <HRMSLayout title="HR Reports">
        <PageHeader eyebrow="Reports" title="HR Reports" description="Generate HR reports with filters and exports." primary-action="Generate Report" />

        <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="grid gap-3 border-b border-slate-200 p-5 md:grid-cols-[1fr_220px_180px]">
                <input class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none ring-blue-100 placeholder:text-slate-400 focus:ring-4" placeholder="Search report name or number" />
                <Select v-model="categoryFilter"><SelectTrigger class="w-[180px]"><SelectValue placeholder="All categories" /></SelectTrigger><SelectContent><SelectItem value="all">All categories</SelectItem><SelectItem value="medical">Medical Claims</SelectItem><SelectItem value="overtime">Overtime</SelectItem><SelectItem value="demographic">Demographic</SelectItem><SelectItem value="compliance">Compliance</SelectItem><SelectItem value="training">Training</SelectItem></SelectContent></Select>
                <Select v-model="formatFilter"><SelectTrigger class="w-[160px]"><SelectValue placeholder="All formats" /></SelectTrigger><SelectContent><SelectItem value="all">All formats</SelectItem><SelectItem value="pdf">PDF</SelectItem><SelectItem value="excel">Excel</SelectItem></SelectContent></Select>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3">No.</th>
                            <th class="px-5 py-3">Report</th>
                            <th class="px-5 py-3">Category</th>
                            <th class="px-5 py-3">Format</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="report in reports" :key="report.no" class="hover:bg-slate-50">
                            <td class="px-5 py-4 font-semibold text-slate-900">{{ report.no }}</td>
                            <td class="px-5 py-4 font-semibold text-slate-950">{{ report.title }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ report.category }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ report.format }}</td>
                            <td class="px-5 py-4"><StatusPill :tone="report.tone">Available</StatusPill></td>
                            <td class="px-5 py-4 text-right">
                                <button class="font-semibold text-blue-700 hover:text-blue-800" type="button">Generate</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </HRMSLayout>
</template>
