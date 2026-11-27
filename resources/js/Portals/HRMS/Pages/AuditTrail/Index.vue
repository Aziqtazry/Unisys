<script setup lang="ts">
import HRMSLayout from '../../Layouts/HRMSLayout.vue';
import { ref, computed } from 'vue';
import { Search, Eye, RotateCcw } from '@lucide/vue';
import AppDataCard from '@/Shared/Components/AppDataCard.vue';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';
import { Badge } from '@/Shared/Components/ui/badge';
import {
    Table, TableBody, TableCell, TableHead, TableHeader, TableRow,
} from '@/Shared/Components/ui/table';
import {
    Select, SelectContent, SelectItem, SelectTrigger, SelectValue,
} from '@/Shared/Components/ui/select';
import {
    Dialog, DialogContent, DialogDescription, DialogHeader, DialogTitle,
} from '@/Shared/Components/ui/dialog';

type LogType = 'create' | 'edit' | 'delete' | 'login' | 'lockout';

type FieldChange = {
    field: string;
    oldValue: string | null;
    newValue: string | null;
};

type AuditLog = {
    id: number;
    logType: LogType;
    tableName: string | null;
    recordLabel: string | null;
    staffName: string;
    staffId: string;
    userEmail: string;
    ipAddress: string;
    createdAt: string;
    timeAgo: string;
    changes: FieldChange[];
};

const logs = ref<AuditLog[]>([
    {
        id: 1, logType: 'edit', tableName: 'employees', recordLabel: 'AC-0152 — Nur Aisyah binti Hassan',
        staffName: 'Hana Abdullah', staffId: 'AC-0001', userEmail: 'hana.abdullah@vms.edu.my', ipAddress: '10.11.2.41',
        createdAt: '2026-07-23 09:42', timeAgo: '2 hours ago',
        changes: [
            { field: 'department', oldValue: 'Finance', newValue: 'Finance & Bursary' },
            { field: 'position', oldValue: 'Executive', newValue: 'Senior Executive' },
        ],
    },
    {
        id: 2, logType: 'login', tableName: null, recordLabel: null,
        staffName: 'Daniel bin Tan', staffId: 'AC-0119', userEmail: 'daniel.tan@vms.edu.my', ipAddress: '10.11.3.87',
        createdAt: '2026-07-23 08:31', timeAgo: '3 hours ago', changes: [],
    },
    {
        id: 3, logType: 'create', tableName: 'leave_applications', recordLabel: 'LV-2026-0046',
        staffName: 'Melissa Wong Li Mei', staffId: 'AC-0098', userEmail: 'melissa.wong@vms.edu.my', ipAddress: '10.11.2.104',
        createdAt: '2026-07-23 08:05', timeAgo: '4 hours ago',
        changes: [
            { field: 'leave_type', oldValue: null, newValue: 'Annual Leave' },
            { field: 'date_from', oldValue: null, newValue: '2026-08-03' },
            { field: 'date_to', oldValue: null, newValue: '2026-08-05' },
        ],
    },
    {
        id: 4, logType: 'edit', tableName: 'settings_leave_types', recordLabel: 'MC — Medical Leave',
        staffName: 'Hana Abdullah', staffId: 'AC-0001', userEmail: 'hana.abdullah@vms.edu.my', ipAddress: '10.11.2.41',
        createdAt: '2026-07-22 16:20', timeAgo: '1 day ago',
        changes: [
            { field: 'max_days', oldValue: '12', newValue: '14' },
            { field: 'required_document', oldValue: 'false', newValue: 'true' },
        ],
    },
    {
        id: 5, logType: 'delete', tableName: 'announcements', recordLabel: 'Old townhall notice (May)',
        staffName: 'Hana Abdullah', staffId: 'AC-0001', userEmail: 'hana.abdullah@vms.edu.my', ipAddress: '10.11.2.41',
        createdAt: '2026-07-22 15:47', timeAgo: '1 day ago', changes: [],
    },
    {
        id: 6, logType: 'lockout', tableName: null, recordLabel: null,
        staffName: 'Ravi a/l Kumar', staffId: 'AC-0087', userEmail: 'ravi.kumar@vms.edu.my', ipAddress: '172.16.9.22',
        createdAt: '2026-07-22 12:03', timeAgo: '1 day ago', changes: [],
    },
    {
        id: 7, logType: 'create', tableName: 'employees', recordLabel: 'AC-0215 — Aisyah binti Rahman',
        staffName: 'Hana Abdullah', staffId: 'AC-0001', userEmail: 'hana.abdullah@vms.edu.my', ipAddress: '10.11.2.41',
        createdAt: '2026-07-22 10:14', timeAgo: '1 day ago',
        changes: [
            { field: 'staff_id', oldValue: null, newValue: 'AC-0215' },
            { field: 'name', oldValue: null, newValue: 'Aisyah binti Rahman' },
            { field: 'department', oldValue: null, newValue: 'Student Affairs' },
        ],
    },
    {
        id: 8, logType: 'edit', tableName: 'medical_claims', recordLabel: 'MC-2026-0031 — status',
        staffName: 'Hana Abdullah', staffId: 'AC-0001', userEmail: 'hana.abdullah@vms.edu.my', ipAddress: '10.11.2.41',
        createdAt: '2026-07-21 17:38', timeAgo: '2 days ago',
        changes: [
            { field: 'status', oldValue: 'Pending', newValue: 'Approved' },
        ],
    },
    {
        id: 9, logType: 'login', tableName: null, recordLabel: null,
        staffName: 'Ahmad Faisal bin Razak', staffId: 'AC-0201', userEmail: 'ahmad.faisal@vms.edu.my', ipAddress: '10.11.5.19',
        createdAt: '2026-07-21 08:12', timeAgo: '2 days ago', changes: [],
    },
    {
        id: 10, logType: 'delete', tableName: 'payslip_uploads', recordLabel: 'payslip-batch-2026-05-dupe.zip',
        staffName: 'Hana Abdullah', staffId: 'AC-0001', userEmail: 'hana.abdullah@vms.edu.my', ipAddress: '10.11.2.41',
        createdAt: '2026-07-20 14:55', timeAgo: '3 days ago', changes: [],
    },
]);

const searchQuery = ref('');
const typeFilter = ref<'all' | LogType>('all');
const tableFilter = ref('all');

const tableNames = computed(() => [...new Set(logs.value.map(l => l.tableName).filter(Boolean))] as string[]);

const filteredLogs = computed(() => {
    return logs.value.filter((log) => {
        const q = searchQuery.value.toLowerCase();
        const matchesSearch = log.staffName.toLowerCase().includes(q) ||
            log.staffId.toLowerCase().includes(q) ||
            (log.recordLabel?.toLowerCase().includes(q) ?? false);
        const matchesType = typeFilter.value === 'all' || log.logType === typeFilter.value;
        const matchesTable = tableFilter.value === 'all' || log.tableName === tableFilter.value;
        return matchesSearch && matchesType && matchesTable;
    });
});

function resetFilters() {
    searchQuery.value = '';
    typeFilter.value = 'all';
    tableFilter.value = 'all';
}

function typeBadgeVariant(type: LogType): 'default' | 'secondary' | 'outline' | 'destructive' {
    switch (type) {
        case 'create': return 'default';
        case 'edit': return 'secondary';
        case 'delete': return 'destructive';
        case 'lockout': return 'destructive';
        case 'login': return 'outline';
    }
}

const detailOpen = ref(false);
const selectedLog = ref<AuditLog | null>(null);

function openDetail(log: AuditLog) {
    selectedLog.value = log;
    detailOpen.value = true;
}
</script>

<template>
    <HRMSLayout title="Audit Trail">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Audit Trail</h1>
                <p class="mt-1 text-sm text-muted-foreground">System activity log — record changes, logins, and security events.</p>
            </div>
        </div>

        <AppDataCard title="Activity Log" icon="clipboard" variant="section" class="mt-6">
            <template #actions>
                <Badge variant="muted">{{ filteredLogs.length }} of {{ logs.length }}</Badge>
            </template>

            <div class="flex flex-wrap items-center gap-3 border-b p-4">
                <div class="relative flex-1 min-w-[200px]">
                    <Search class="absolute left-3 top-1/2 -translate-y-1/2 size-4 text-muted-foreground" />
                    <Input v-model="searchQuery" placeholder="Search by name, staff ID, or record..." class="pl-9" />
                </div>
                <Select v-model="typeFilter">
                    <SelectTrigger class="w-[140px]">
                        <SelectValue placeholder="All types" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all">All types</SelectItem>
                        <SelectItem value="create">create</SelectItem>
                        <SelectItem value="edit">edit</SelectItem>
                        <SelectItem value="delete">delete</SelectItem>
                        <SelectItem value="login">login</SelectItem>
                        <SelectItem value="lockout">lockout</SelectItem>
                    </SelectContent>
                </Select>
                <Select v-model="tableFilter">
                    <SelectTrigger class="w-[180px]">
                        <SelectValue placeholder="All tables" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all">All tables</SelectItem>
                        <SelectItem v-for="t in tableNames" :key="t" :value="t">{{ t }}</SelectItem>
                    </SelectContent>
                </Select>
                <Button variant="outline" size="icon" title="Reset filters" @click="resetFilters">
                    <RotateCcw class="size-4" />
                </Button>
            </div>

            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Time</TableHead>
                        <TableHead>Type</TableHead>
                        <TableHead>Record</TableHead>
                        <TableHead>Staff</TableHead>
                        <TableHead>IP Address</TableHead>
                        <TableHead class="text-right">Actions</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="log in filteredLogs" :key="log.id">
                        <TableCell>
                            <span class="text-sm">{{ log.timeAgo }}</span>
                            <p class="text-xs text-muted-foreground">{{ log.createdAt }}</p>
                        </TableCell>
                        <TableCell>
                            <Badge :variant="typeBadgeVariant(log.logType)">{{ log.logType }}</Badge>
                            <span v-if="log.tableName" class="ml-1.5 text-xs text-muted-foreground">{{ log.tableName }}</span>
                        </TableCell>
                        <TableCell class="text-sm text-muted-foreground">{{ log.recordLabel ?? '—' }}</TableCell>
                        <TableCell>
                            <span class="text-sm font-medium">{{ log.staffName }}</span>
                            <p class="text-xs text-muted-foreground">{{ log.staffId }}</p>
                        </TableCell>
                        <TableCell class="font-mono text-xs text-muted-foreground">{{ log.ipAddress }}</TableCell>
                        <TableCell class="text-right">
                            <Button variant="ghost" size="icon-sm" title="View details" @click="openDetail(log)">
                                <Eye class="size-4 text-slate-600 hover:text-blue-600" />
                            </Button>
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="filteredLogs.length === 0">
                        <TableCell colspan="6" class="text-center text-muted-foreground py-8">
                            No activity found for the current filters.
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </AppDataCard>

        <!-- Detail dialog -->
        <Dialog v-model:open="detailOpen">
            <DialogContent v-if="selectedLog" class="max-w-lg">
                <DialogHeader>
                    <DialogTitle class="flex items-center gap-2">
                        Activity #{{ selectedLog.id }}
                        <Badge :variant="typeBadgeVariant(selectedLog.logType)">{{ selectedLog.logType }}</Badge>
                    </DialogTitle>
                    <DialogDescription>{{ selectedLog.createdAt }} · {{ selectedLog.timeAgo }}</DialogDescription>
                </DialogHeader>

                <div class="space-y-4 py-2 text-sm">
                    <div class="grid grid-cols-2 gap-3 rounded-lg border p-3">
                        <div>
                            <p class="text-xs text-muted-foreground">Performed by</p>
                            <p class="font-medium">{{ selectedLog.staffName }}</p>
                            <p class="text-xs text-muted-foreground">{{ selectedLog.staffId }} · {{ selectedLog.userEmail }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-muted-foreground">IP Address</p>
                            <p class="font-mono font-medium">{{ selectedLog.ipAddress }}</p>
                        </div>
                    </div>

                    <div v-if="selectedLog.tableName">
                        <p class="text-xs text-muted-foreground">Affected record</p>
                        <p class="font-medium">{{ selectedLog.tableName }} <span v-if="selectedLog.recordLabel">— {{ selectedLog.recordLabel }}</span></p>
                    </div>

                    <div v-if="selectedLog.changes.length > 0">
                        <p class="mb-2 text-xs font-medium text-muted-foreground">Field changes</p>
                        <div class="rounded-lg border">
                            <div class="grid grid-cols-[1fr_1fr_1fr] gap-2 border-b bg-muted/40 px-3 py-2 text-xs font-medium text-muted-foreground">
                                <span>Field</span>
                                <span>Old value</span>
                                <span>New value</span>
                            </div>
                            <div v-for="change in selectedLog.changes" :key="change.field" class="grid grid-cols-[1fr_1fr_1fr] gap-2 border-b px-3 py-2 last:border-0">
                                <span class="font-mono text-xs font-semibold">{{ change.field }}</span>
                                <span class="text-xs" :class="change.oldValue === null ? 'italic text-muted-foreground' : 'text-rose-600'">
                                    {{ change.oldValue ?? '(none)' }}
                                </span>
                                <span class="text-xs text-emerald-600">{{ change.newValue }}</span>
                            </div>
                        </div>
                    </div>
                    <p v-else class="text-sm italic text-muted-foreground">
                        {{ selectedLog.logType === 'login' ? 'Successful sign-in.' : selectedLog.logType === 'lockout' ? 'Account locked after repeated failed sign-in attempts.' : 'No field-level changes recorded.' }}
                    </p>
                </div>
            </DialogContent>
        </Dialog>
    </HRMSLayout>
</template>
