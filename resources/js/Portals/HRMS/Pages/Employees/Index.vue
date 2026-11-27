<script setup lang="ts">
import { ref } from 'vue';
import {
    Select, SelectContent, SelectItem, SelectTrigger, SelectValue,
} from '@/Shared/Components/ui/select';
import HRMSLayout from '../../Layouts/HRMSLayout.vue';
import PageHeader from '../../Components/PageHeader.vue';
import StatCard from '../../Components/StatCard.vue';
import StatusPill from '../../Components/StatusPill.vue';
import { Eye, UserCog, ShieldCheck } from '@lucide/vue';

const departmentFilter = ref('all');
const statusFilter = ref('all');
const roleFilter = ref('all');

const employees = [
    {
        staffNo: 'HR-0042',
        name: 'Hana Abdullah',
        email: 'hana.abdullah@unisys.edu.my',
        department: 'Human Resources',
        position: 'Senior HR Officer',
        account: 'Active',
        accountTone: 'green' as const,
        roles: ['Employee', 'HR Officer'],
    },
    {
        staffNo: 'AC-0188',
        name: 'Dr. Amir Zain',
        email: 'amir.zain@unisys.edu.my',
        department: 'Faculty of Computing',
        position: 'Senior Lecturer',
        account: 'Active',
        accountTone: 'green' as const,
        roles: ['Employee', 'Lecturer', 'Supervisor'],
    },
    {
        staffNo: 'FN-0111',
        name: 'Melissa Wong',
        email: 'melissa.wong@unisys.edu.my',
        department: 'Finance',
        position: 'Finance Executive',
        account: 'Pending Setup',
        accountTone: 'yellow' as const,
        roles: ['Employee'],
    },
    {
        staffNo: 'OP-0029',
        name: 'Ravi Kumar',
        email: 'ravi.kumar@unisys.edu.my',
        department: 'Operations',
        position: 'Facilities Officer',
        account: 'Contract',
        accountTone: 'blue' as const,
        roles: ['Employee'],
    },
];
</script>

<template>
    <HRMSLayout title="Employees">
        <PageHeader
            eyebrow="People"
            title="Employees"
            description="HR can view every employee, edit employee profiles and account access, assign roles, and control department, position, and reporting relationships."
            primary-action="Add Employee"
            primary-action-href="/hrms/employees/create"
        />

        <section class="grid gap-4 md:grid-cols-4">
            <StatCard label="Total Employees" value="248" helper="Active staff records" tone="blue" />
            <StatCard label="Active Accounts" value="231" helper="Can sign in to UniSys" tone="emerald" />
            <StatCard label="Pending Setup" value="7" helper="Need login or role assignment" tone="amber" />
            <StatCard label="Role Groups" value="12" helper="Employee, HR, HOD, lecturer" tone="rose" />
        </section>

        <section class="mt-6 rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="grid gap-3 border-b border-slate-200 p-5 md:grid-cols-[1fr_180px_180px_180px]">
                <input class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none ring-blue-100 placeholder:text-slate-400 focus:ring-4" placeholder="Search by name, staff no, email..." />
                <Select v-model="departmentFilter"><SelectTrigger class="w-[180px]"><SelectValue placeholder="All departments" /></SelectTrigger><SelectContent><SelectItem value="all">All departments</SelectItem><SelectItem value="finance">Finance</SelectItem><SelectItem value="it">IT Services</SelectItem><SelectItem value="student-affairs">Student Affairs</SelectItem><SelectItem value="faculty">Faculty</SelectItem></SelectContent></Select>
                <Select v-model="statusFilter"><SelectTrigger class="w-[180px]"><SelectValue placeholder="All account statuses" /></SelectTrigger><SelectContent><SelectItem value="all">All statuses</SelectItem><SelectItem value="active">Active</SelectItem><SelectItem value="inactive">Inactive</SelectItem></SelectContent></Select>
                <Select v-model="roleFilter"><SelectTrigger class="w-[180px]"><SelectValue placeholder="All roles" /></SelectTrigger><SelectContent><SelectItem value="all">All roles</SelectItem><SelectItem value="employee">Employee</SelectItem><SelectItem value="hr">HR Officer</SelectItem><SelectItem value="supervisor">Supervisor/HOD</SelectItem><SelectItem value="lecturer">Lecturer</SelectItem></SelectContent></Select>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Staff No</th>
                            <th class="px-5 py-3">Employee</th>
                            <th class="px-5 py-3">Department</th>
                            <th class="px-5 py-3">Position</th>
                            <th class="px-5 py-3">Account</th>
                            <th class="px-5 py-3">Roles</th>
                            <th class="px-5 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="employee in employees" :key="employee.staffNo" class="hover:bg-slate-50">
                            <td class="px-5 py-4 font-semibold text-slate-900">{{ employee.staffNo }}</td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-950">{{ employee.name }}</p>
                                <p class="text-xs text-slate-500">{{ employee.email }}</p>
                            </td>
                            <td class="px-5 py-4 text-slate-600">{{ employee.department }}</td>
                            <td class="px-5 py-4 text-slate-600">{{ employee.position }}</td>
                            <td class="px-5 py-4"><StatusPill :tone="employee.accountTone">{{ employee.account }}</StatusPill></td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap gap-1.5">
                                    <span v-for="role in employee.roles" :key="`${employee.staffNo}-${role}`" class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700">{{ role }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-1">
                                    <a :href="`/hrms/employees/${employee.staffNo}`" class="inline-flex size-8 items-center justify-center rounded-lg text-slate-400 hover:bg-blue-50 hover:text-blue-700 transition-colors" title="View"><Eye class="size-4" /></a>
                                    <button class="inline-flex size-8 items-center justify-center rounded-lg text-slate-400 hover:bg-blue-50 hover:text-blue-700 transition-colors" type="button" title="Edit Account"><UserCog class="size-4" /></button>
                                    <button class="inline-flex size-8 items-center justify-center rounded-lg text-slate-400 hover:bg-blue-50 hover:text-blue-700 transition-colors" type="button" title="Roles"><ShieldCheck class="size-4" /></button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

    </HRMSLayout>
</template>
