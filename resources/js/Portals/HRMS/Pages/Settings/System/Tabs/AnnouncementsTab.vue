<script setup lang="ts">
import ModernDateField from '@/Portals/HRMS/Components/ModernDateField.vue';
import StatusPill from '@/Portals/HRMS/Components/StatusPill.vue';
import { Button } from '@/Shared/Components/ui/button';
import {
    Select, SelectContent, SelectItem, SelectTrigger, SelectValue,
} from '@/Shared/Components/ui/select';
import { ref } from 'vue';

const audience = ref('all');

const announcements = [
    {
        title: 'HR town hall this Friday',
        audience: 'All employees',
        publishWindow: '11 Jun 2026 - 14 Jun 2026',
        author: 'Hana Abdullah',
        status: 'Published',
        tone: 'green' as const,
    },
    {
        title: 'Payroll cutoff reminder',
        audience: 'All employees',
        publishWindow: '12 Jun 2026 - 13 Jun 2026',
        author: 'Hana Abdullah',
        status: 'Scheduled',
        tone: 'blue' as const,
    },
    {
        title: 'Medical claim document checklist',
        audience: 'All employees',
        publishWindow: 'Draft',
        author: 'HR Operations',
        status: 'Draft',
        tone: 'yellow' as const,
    },
];
</script>

<template>
    <div class="mt-2">
        <div class="grid gap-6 xl:grid-cols-[0.95fr_1.35fr]">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-blue-600">HR only</p>
                        <h2 class="mt-1 text-lg font-bold text-slate-950">Create announcement</h2>
                        <p class="mt-1 text-sm text-slate-500">Published announcements appear on the HRMS dashboard for all users.</p>
                    </div>
                    <StatusPill tone="blue">HR Access</StatusPill>
                </div>

                <form class="mt-6 space-y-4">
                    <div>
                        <label class="text-sm font-semibold text-slate-700" for="announcement-title">Title</label>
                        <input id="announcement-title" class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none ring-blue-100 placeholder:text-slate-400 focus:ring-4" placeholder="e.g. HR town hall this Friday" />
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-slate-700" for="announcement-message">Message</label>
                        <textarea id="announcement-message" class="mt-2 min-h-28 w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none ring-blue-100 placeholder:text-slate-400 focus:ring-4" placeholder="Write the announcement shown on employee dashboards." />
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <ModernDateField label="Start Date" value="2026-06-11" />
                        <ModernDateField label="End Date" value="2026-06-14" />
                    </div>

                    <div>
                        <label class="text-sm font-semibold text-slate-700" for="announcement-audience">Audience</label>
                        <Select v-model="audience">
                            <SelectTrigger id="announcement-audience" class="mt-2 w-full">
                                <SelectValue placeholder="Select audience" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="all">All employees</SelectItem>
                                <SelectItem value="hr">HR team only</SelectItem>
                                <SelectItem value="supervisors">Supervisors/HOD</SelectItem>
                            </SelectContent>
                        </Select>
                    </div>

                    <div class="flex flex-wrap gap-3 pt-2">
                        <button class="rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700" type="button">Publish Announcement</button>
                        <button class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50" type="button">Save Draft</button>
                    </div>
                </form>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 p-6">
                    <h2 class="text-lg font-bold text-slate-950">Announcement list</h2>
                    <p class="mt-1 text-sm text-slate-500">Manage dashboard messages created by HR.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-5 py-3">Title</th>
                                <th class="px-5 py-3">Audience</th>
                                <th class="px-5 py-3">Publish Window</th>
                                <th class="px-5 py-3">Author</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="announcement in announcements" :key="announcement.title" class="hover:bg-slate-50">
                                <td class="px-5 py-4 font-semibold text-slate-900">{{ announcement.title }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ announcement.audience }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ announcement.publishWindow }}</td>
                                <td class="px-5 py-4 text-slate-600">{{ announcement.author }}</td>
                                <td class="px-5 py-4"><StatusPill :tone="announcement.tone">{{ announcement.status }}</StatusPill></td>
                                <td class="px-5 py-4 text-right"><button class="font-semibold text-blue-700 hover:text-blue-800" type="button">Edit</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>
