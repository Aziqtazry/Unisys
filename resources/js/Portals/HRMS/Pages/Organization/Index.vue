<script setup lang="ts">
import HRMSLayout from '../../Layouts/HRMSLayout.vue';
import PageHeader from '../../Components/PageHeader.vue';
import StatCard from '../../Components/StatCard.vue';
import StatusPill from '../../Components/StatusPill.vue';
import { ref, computed } from 'vue';
import { Button } from '@/Shared/Components/ui/button';
import { Badge } from '@/Shared/Components/ui/badge';
import {
    Dialog, DialogContent, DialogDescription, DialogFooter,
    DialogHeader, DialogTitle,
} from '@/Shared/Components/ui/dialog';
import { Input } from '@/Shared/Components/ui/input';
import { Label } from '@/Shared/Components/ui/label';
import {
    Building2, ChevronDown, ChevronRight, Plus, Pencil,
    Users, MapPin,
} from '@lucide/vue';

interface Department {
    id: string;
    name: string;
    head: string;
    staffCount: number;
}

interface Faculty {
    id: string;
    name: string;
    code: string;
    hod: string;
    staffCount: number;
    departments: Department[];
}

interface Campus {
    id: string;
    name: string;
    location: string;
    totalStaff: number;
    faculties: Faculty[];
    expanded: boolean;
}

const campuses = ref<Campus[]>([
    {
        id: 'C1', name: 'APEX Kuala Lumpur', location: 'Kuala Lumpur, Malaysia', totalStaff: 186, expanded: true,
        faculties: [
            {
                id: 'F1', name: 'Faculty of Computing', code: 'FOC', hod: 'Dr. Amir Zain', staffCount: 42,
                departments: [
                    { id: 'D1', name: 'Computer Science', head: 'Prof. Siti Rahmah', staffCount: 18 },
                    { id: 'D2', name: 'Information Systems', head: 'Dr. Raj Kumar', staffCount: 14 },
                    { id: 'D3', name: 'Software Engineering', head: 'Dr. Lim Wei', staffCount: 10 },
                ],
            },
            {
                id: 'F2', name: 'Faculty of Business', code: 'FOB', hod: 'Dr. Nur Hidayah', staffCount: 38,
                departments: [
                    { id: 'D4', name: 'Accounting', head: 'Ms. Susan Tan', staffCount: 16 },
                    { id: 'D5', name: 'Marketing', head: 'Mr. Azlan Hassan', staffCount: 12 },
                    { id: 'D6', name: 'Management', head: 'Dr. Wong Chee Keong', staffCount: 10 },
                ],
            },
            {
                id: 'F3', name: 'Human Resources', code: 'HR', hod: 'Farid Rahman', staffCount: 12,
                departments: [
                    { id: 'D7', name: 'Recruitment', head: 'Hana Abdullah', staffCount: 5 },
                    { id: 'D8', name: 'Payroll & Benefits', head: 'Aiman Hakim', staffCount: 7 },
                ],
            },
            {
                id: 'F4', name: 'Operations', code: 'OPS', hod: 'Daniel Tan', staffCount: 22,
                departments: [
                    { id: 'D9', name: 'Facilities', head: 'Mr. Goh Raj', staffCount: 12 },
                    { id: 'D10', name: 'IT Services', head: 'Ravi Kumar', staffCount: 10 },
                ],
            },
        ],
    },
    {
        id: 'C2', name: 'APEX Penang', location: 'Penang, Malaysia', totalStaff: 64, expanded: false,
        faculties: [
            {
                id: 'F5', name: 'Faculty of Engineering', code: 'FOE', hod: 'Dr. Ahmad Fauzi', staffCount: 28,
                departments: [
                    { id: 'D11', name: 'Electrical Engineering', head: 'Dr. Ng Pei Ling', staffCount: 15 },
                    { id: 'D12', name: 'Mechanical Engineering', head: 'Dr. Hasan Ali', staffCount: 13 },
                ],
            },
            {
                id: 'F6', name: 'Student Affairs', code: 'SA', hod: 'Ms. Sarah Lee', staffCount: 36,
                departments: [
                    { id: 'D13', name: 'Registry', head: 'Siti Mariam', staffCount: 20 },
                    { id: 'D14', name: 'Counseling', head: 'Dr. Rebecca Khoo', staffCount: 16 },
                ],
            },
        ],
    },
]);

const expandedFaculties = ref<Set<string>>(new Set(['F1']));
const searchQuery = ref('');

function toggleCampus(campus: Campus) {
    campus.expanded = !campus.expanded;
}

function toggleFaculty(facultyId: string) {
    if (expandedFaculties.value.has(facultyId)) {
        expandedFaculties.value.delete(facultyId);
    } else {
        expandedFaculties.value.add(facultyId);
    }
}

const totalStaff = computed(() => campuses.value.reduce((sum, c) => sum + c.totalStaff, 0));
const totalFaculties = computed(() => campuses.value.reduce((sum, c) => sum + c.faculties.length, 0));
const totalDepartments = computed(() =>
    campuses.value.reduce((sum, c) => sum + c.faculties.reduce((s, f) => s + f.departments.length, 0), 0)
);

const stats = [
    { label: 'Campuses', value: String(campuses.value.length), helper: 'Active locations', tone: 'blue' as const },
    { label: 'Faculties/Divisions', value: String(totalFaculties.value), helper: 'All campuses', tone: 'emerald' as const },
    { label: 'Departments', value: String(totalDepartments.value), helper: 'Including units', tone: 'amber' as const },
    { label: 'Total Staff', value: String(totalStaff.value), helper: 'Across organization', tone: 'rose' as const },
];

/* ---- Add dialog ---- */
const addDialog = ref(false);
const addType = ref<'campus' | 'faculty' | 'department'>('faculty');
const addParent = ref('');
const addName = ref('');
const addCode = ref('');
const addHead = ref('');

function openAddDialog(type: 'campus' | 'faculty' | 'department', parentId = '') {
    addType.value = type;
    addParent.value = parentId;
    addName.value = '';
    addCode.value = '';
    addHead.value = '';
    addDialog.value = true;
}
</script>

<template>
    <HRMSLayout title="Organization">
        <PageHeader
            eyebrow="Organization"
            title="Departments & Positions"
            description="Maintain campuses, faculties, departments, units, positions, and reporting structure."
            primary-action="Add Campus"
        />

        <section class="grid gap-4 md:grid-cols-4">
            <StatCard
                v-for="stat in stats"
                :key="stat.label"
                v-bind="stat"
            />
        </section>

        <section class="mt-6 rounded-2xl border border-slate-200 bg-white shadow-sm">
            <!-- Toolbar -->
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 p-5">
                <div>
                    <h2 class="font-bold text-slate-950">Organization Tree</h2>
                    <p class="mt-0.5 text-sm text-slate-500">Click to expand campuses and faculties.</p>
                </div>
                <div class="flex items-center gap-3">
                    <input
                        v-model="searchQuery"
                        class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none ring-blue-100 placeholder:text-slate-400 focus:ring-4"
                        placeholder="Search faculty or department..."
                    />
                    <Button size="sm" variant="outline" @click="openAddDialog('faculty')">
                        <Plus class="mr-1.5 size-3.5" /> Add Faculty
                    </Button>
                </div>
            </div>

            <!-- Tree -->
            <div class="divide-y divide-slate-100">
                <div v-for="campus in campuses" :key="campus.id" class="p-5">
                    <!-- Campus header -->
                    <div
                        class="flex cursor-pointer items-center gap-3"
                        @click="toggleCampus(campus)"
                    >
                        <div class="flex size-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <Building2 class="size-5" />
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center gap-2">
                                <p class="text-base font-bold text-slate-950">{{ campus.name }}</p>
                                <Badge variant="secondary" class="bg-blue-50 text-blue-700">{{ campus.location }}</Badge>
                            </div>
                            <p class="mt-0.5 text-sm text-slate-500">
                                {{ campus.faculties.length }} faculties · {{ campus.totalStaff }} staff
                            </p>
                        </div>
                        <component
                            :is="campus.expanded ? ChevronDown : ChevronRight"
                            class="size-5 text-slate-400"
                        />
                    </div>

                    <!-- Faculty list -->
                    <div v-if="campus.expanded" class="mt-4 space-y-2 pl-14">
                        <div
                            v-for="faculty in campus.faculties.filter(f =>
                                !searchQuery || f.name.toLowerCase().includes(searchQuery.toLowerCase()) ||
                                f.departments.some(d => d.name.toLowerCase().includes(searchQuery.toLowerCase()))
                            )"
                            :key="faculty.id"
                            class="rounded-xl border border-slate-100"
                        >
                            <!-- Faculty header -->
                            <div
                                class="flex cursor-pointer items-center gap-3 p-4 hover:bg-slate-50"
                                @click="toggleFaculty(faculty.id)"
                            >
                                <component
                                    :is="expandedFaculties.has(faculty.id) ? ChevronDown : ChevronRight"
                                    class="size-4 text-slate-400"
                                />
                                <div class="flex-1">
                                    <div class="flex items-center gap-2">
                                        <p class="font-semibold text-slate-900">{{ faculty.name }}</p>
                                        <Badge variant="outline">{{ faculty.code }}</Badge>
                                        <Badge variant="secondary" class="bg-slate-100 text-slate-600">
                                            <Users class="mr-1 size-3" /> {{ faculty.staffCount }}
                                        </Badge>
                                    </div>
                                    <p class="mt-0.5 text-sm text-slate-500">HOD: {{ faculty.hod }}</p>
                                </div>
                                <Button
                                    size="sm" variant="ghost"
                                    @click.stop="openAddDialog('department', faculty.id)"
                                >
                                    <Plus class="mr-1 size-3" /> Dept
                                </Button>
                                <Button size="sm" variant="ghost" @click.stop>
                                    <Pencil class="size-3.5" />
                                </Button>
                            </div>

                            <!-- Department list -->
                            <div v-if="expandedFaculties.has(faculty.id)" class="border-t border-slate-100">
                                <div
                                    v-for="dept in faculty.departments.filter(d =>
                                        !searchQuery || d.name.toLowerCase().includes(searchQuery.toLowerCase())
                                    )"
                                    :key="dept.id"
                                    class="flex items-center gap-3 p-4 pl-12 hover:bg-slate-50"
                                >
                                    <div class="flex size-7 items-center justify-center rounded-lg bg-slate-100 text-slate-400">
                                        <MapPin class="size-3.5" />
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-slate-800">{{ dept.name }}</p>
                                        <p class="text-xs text-slate-400">Head: {{ dept.head }} · {{ dept.staffCount }} staff</p>
                                    </div>
                                    <StatusPill tone="green">Active</StatusPill>
                                    <Button size="sm" variant="ghost" @click.stop>
                                        <Pencil class="size-3.5" />
                                    </Button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Add Dialog -->
        <Dialog v-model:open="addDialog">
            <DialogContent class="sm:max-w-[440px]">
                <DialogHeader>
                    <DialogTitle>
                        Add {{ addType === 'campus' ? 'Campus' : addType === 'faculty' ? 'Faculty / Division' : 'Department' }}
                    </DialogTitle>
                    <DialogDescription>
                        Create a new {{ addType }} in the organization structure.
                    </DialogDescription>
                </DialogHeader>

                <div class="space-y-4 py-2">
                    <div class="space-y-2">
                        <Label for="add-name">Name</Label>
                        <Input id="add-name" v-model="addName" :placeholder="addType === 'campus' ? 'APEX Johor Bahru' : addType === 'faculty' ? 'Faculty of Arts' : 'Research & Development'" />
                    </div>
                    <div v-if="addType !== 'department'" class="space-y-2">
                        <Label for="add-code">Code</Label>
                        <Input id="add-code" v-model="addCode" placeholder="FOA" />
                    </div>
                    <div class="space-y-2">
                        <Label for="add-head">Head / HOD</Label>
                        <Input id="add-head" v-model="addHead" placeholder="Staff name" />
                    </div>
                </div>

                <DialogFooter>
                    <Button variant="outline" @click="addDialog = false">Cancel</Button>
                    <Button @click="addDialog = false">Create</Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </HRMSLayout>
</template>
