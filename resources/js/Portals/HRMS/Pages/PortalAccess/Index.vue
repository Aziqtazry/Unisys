<script setup lang="ts">
import HRMSLayout from '../../Layouts/HRMSLayout.vue';
import { ref, computed } from 'vue';
import { Search } from '@lucide/vue';
import AppDataCard from '@/Shared/Components/AppDataCard.vue';
import { Avatar, AvatarFallback } from '@/Shared/Components/ui/avatar';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';
import { Badge } from '@/Shared/Components/ui/badge';
import { Switch } from '@/Shared/Components/ui/switch';
import {
    Table, TableBody, TableCell, TableHead, TableHeader, TableRow,
} from '@/Shared/Components/ui/table';
import {
    Select, SelectContent, SelectItem, SelectTrigger, SelectValue,
} from '@/Shared/Components/ui/select';

type StaffAccess = {
    id: number;
    staffNo: string;
    name: string;
    initials: string;
    email: string;
    department: string;
    position: string;
    canAccessHepa: boolean;
    canAccessAdmin: boolean;
    canLecture: boolean;
};

const staff = ref<StaffAccess[]>([
    { id: 1, staffNo: 'AC-0001', name: 'Hana Abdullah', initials: 'HA', email: 'hana.abdullah@vms.edu.my', department: 'Human Resources', position: 'HR Officer', canAccessHepa: false, canAccessAdmin: true, canLecture: false },
    { id: 2, staffNo: 'AC-0188', name: 'Dr. Amir Zain bin Omar', initials: 'AZ', email: 'amir.zain@vms.edu.my', department: 'Faculty of Computing', position: 'Senior Lecturer', canAccessHepa: true, canAccessAdmin: false, canLecture: true },
    { id: 3, staffNo: 'AC-0152', name: 'Nur Aisyah binti Hassan', initials: 'NA', email: 'nur.aisyah@vms.edu.my', department: 'Finance', position: 'Senior Executive', canAccessHepa: false, canAccessAdmin: false, canLecture: false },
    { id: 4, staffNo: 'AC-0119', name: 'Daniel bin Tan', initials: 'DT', email: 'daniel.tan@vms.edu.my', department: 'Student Affairs', position: 'Executive', canAccessHepa: true, canAccessAdmin: false, canLecture: false },
    { id: 5, staffNo: 'AC-0063', name: 'Chan Mei Ling', initials: 'CM', email: 'chan.meiling@vms.edu.my', department: 'Student Affairs', position: 'Counselor', canAccessHepa: true, canAccessAdmin: false, canLecture: false },
    { id: 6, staffNo: 'AC-0201', name: 'Ahmad Faisal bin Razak', initials: 'AF', email: 'ahmad.faisal@vms.edu.my', department: 'Faculty of Engineering', position: 'Lecturer', canAccessHepa: false, canAccessAdmin: false, canLecture: true },
    { id: 7, staffNo: 'AC-0098', name: 'Melissa Wong Li Mei', initials: 'MW', email: 'melissa.wong@vms.edu.my', department: 'Finance', position: 'Accountant', canAccessHepa: false, canAccessAdmin: false, canLecture: false },
    { id: 8, staffNo: 'AC-0087', name: 'Ravi a/l Kumar', initials: 'RK', email: 'ravi.kumar@vms.edu.my', department: 'IT Services', position: 'System Analyst', canAccessHepa: false, canAccessAdmin: true, canLecture: false },
    { id: 9, staffNo: 'AC-0074', name: 'Siti Mariam binti Ismail', initials: 'SM', email: 'siti.mariam@vms.edu.my', department: 'Registry', position: 'Administrative Assistant', canAccessHepa: false, canAccessAdmin: true, canLecture: false },
    { id: 10, staffNo: 'AC-0215', name: 'Aisyah binti Rahman', initials: 'AR', email: 'aisyah.rahman@vms.edu.my', department: 'Student Affairs', position: 'Warden', canAccessHepa: true, canAccessAdmin: false, canLecture: false },
]);

const searchQuery = ref('');
const accessFilter = ref<'all' | 'hepa' | 'admin' | 'lecturer' | 'none'>('all');

const filteredStaff = computed(() => {
    return staff.value.filter((s) => {
        const q = searchQuery.value.toLowerCase();
        const matchesSearch = s.name.toLowerCase().includes(q) ||
            s.staffNo.toLowerCase().includes(q) ||
            s.department.toLowerCase().includes(q);
        const matchesAccess = accessFilter.value === 'all' ||
            (accessFilter.value === 'hepa' && s.canAccessHepa) ||
            (accessFilter.value === 'admin' && s.canAccessAdmin) ||
            (accessFilter.value === 'lecturer' && s.canLecture) ||
            (accessFilter.value === 'none' && !s.canAccessHepa && !s.canAccessAdmin);
        return matchesSearch && matchesAccess;
    });
});

const hepaCount = computed(() => staff.value.filter(s => s.canAccessHepa).length);
const adminCount = computed(() => staff.value.filter(s => s.canAccessAdmin).length);
const lecturerCount = computed(() => staff.value.filter(s => s.canLecture).length);
</script>

<template>
    <HRMSLayout title="Portal Access">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Portal Access</h1>
                <p class="mt-1 text-sm text-muted-foreground">Control which staff can access the HEPA and Admin eACADEMIC portals, and who can teach.</p>
            </div>
        </div>

        <div class="mt-6 grid gap-4 sm:grid-cols-3">
            <div class="rounded-lg border p-4">
                <p class="text-sm text-muted-foreground">HEPA Portal</p>
                <p class="mt-1 text-2xl font-bold">{{ hepaCount }} <span class="text-sm font-normal text-muted-foreground">of {{ staff.length }} staff</span></p>
            </div>
            <div class="rounded-lg border p-4">
                <p class="text-sm text-muted-foreground">Admin Portal</p>
                <p class="mt-1 text-2xl font-bold">{{ adminCount }} <span class="text-sm font-normal text-muted-foreground">of {{ staff.length }} staff</span></p>
            </div>
            <div class="rounded-lg border p-4">
                <p class="text-sm text-muted-foreground">Can Lecture</p>
                <p class="mt-1 text-2xl font-bold">{{ lecturerCount }} <span class="text-sm font-normal text-muted-foreground">of {{ staff.length }} staff</span></p>
            </div>
        </div>

        <AppDataCard title="Staff Portal Access" icon="shield" variant="section" class="mt-6">
            <template #actions>
                <Badge variant="muted">{{ filteredStaff.length }} of {{ staff.length }}</Badge>
            </template>

            <div class="flex flex-wrap items-center gap-3 border-b p-4">
                <div class="relative flex-1 min-w-[200px]">
                    <Search class="absolute left-3 top-1/2 -translate-y-1/2 size-4 text-muted-foreground" />
                    <Input v-model="searchQuery" placeholder="Search by name, staff no, or department..." class="pl-9" />
                </div>
                <Select v-model="accessFilter">
                    <SelectTrigger class="w-[180px]">
                        <SelectValue placeholder="All staff" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all">All staff</SelectItem>
                        <SelectItem value="hepa">HEPA access</SelectItem>
                        <SelectItem value="admin">Admin access</SelectItem>
                        <SelectItem value="lecturer">Can lecture</SelectItem>
                        <SelectItem value="none">No portal access</SelectItem>
                    </SelectContent>
                </Select>
            </div>

            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Staff</TableHead>
                        <TableHead>Department</TableHead>
                        <TableHead class="text-center">HEPA Portal</TableHead>
                        <TableHead class="text-center">Admin Portal</TableHead>
                        <TableHead class="text-center">Can Lecture</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="member in filteredStaff" :key="member.id">
                        <TableCell>
                            <div class="flex items-center gap-3">
                                <Avatar class="size-8">
                                    <AvatarFallback class="bg-primary/10 text-xs font-semibold text-primary">{{ member.initials }}</AvatarFallback>
                                </Avatar>
                                <div>
                                    <p class="font-semibold">{{ member.name }}</p>
                                    <p class="text-xs text-muted-foreground">{{ member.staffNo }} · {{ member.position }}</p>
                                </div>
                            </div>
                        </TableCell>
                        <TableCell class="text-muted-foreground">{{ member.department }}</TableCell>
                        <TableCell class="text-center">
                            <Switch
                                :model-value="member.canAccessHepa"
                                @update:model-value="member.canAccessHepa = $event"
                                class="mx-auto"
                            />
                        </TableCell>
                        <TableCell class="text-center">
                            <Switch
                                :model-value="member.canAccessAdmin"
                                @update:model-value="member.canAccessAdmin = $event"
                                class="mx-auto"
                            />
                        </TableCell>
                        <TableCell class="text-center">
                            <Switch
                                :model-value="member.canLecture"
                                @update:model-value="member.canLecture = $event"
                                class="mx-auto"
                            />
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="filteredStaff.length === 0">
                        <TableCell colspan="5" class="text-center text-muted-foreground py-8">
                            No staff found for the current filters.
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </AppDataCard>
    </HRMSLayout>
</template>
