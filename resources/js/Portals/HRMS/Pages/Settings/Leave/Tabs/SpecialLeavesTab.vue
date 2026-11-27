<script setup lang="ts">
import { ref, computed } from 'vue';
import { Plus, Pencil, Trash2, Search } from '@lucide/vue';
import AppDataCard from '@/Shared/Components/AppDataCard.vue';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';
import { Label } from '@/Shared/Components/ui/label';
import { Badge } from '@/Shared/Components/ui/badge';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/Shared/Components/ui/select';
import { Switch } from '@/Shared/Components/ui/switch';
import {
    Table, TableBody, TableCell, TableHead, TableHeader, TableRow,
} from '@/Shared/Components/ui/table';
import {
    Dialog, DialogContent, DialogDescription, DialogFooter,
    DialogHeader, DialogTitle,
} from '@/Shared/Components/ui/dialog';

type OtherLeaveEntitlement = {
    id: number;
    name: string;
    code: string;
    daysPerYear: number | null;
    countingAllDay: boolean;
    requiredDocument: boolean;
    eligibility: 'All' | 'Male' | 'Female' | 'Married';
    maxOccurrences: number | null;
    isActive: boolean;
};

const otherLeaves = ref<OtherLeaveEntitlement[]>([
    { id: 1, name: 'Maternity Leave', code: 'MTL', daysPerYear: 60, countingAllDay: true, requiredDocument: true, eligibility: 'Female', maxOccurrences: 5, isActive: true },
    { id: 2, name: 'Paternity Leave', code: 'PTL', daysPerYear: 7, countingAllDay: true, requiredDocument: true, eligibility: 'Male', maxOccurrences: 5, isActive: true },
    { id: 3, name: 'Hajj Leave', code: 'HJL', daysPerYear: 40, countingAllDay: true, requiredDocument: true, eligibility: 'All', maxOccurrences: 1, isActive: true },
    { id: 4, name: 'Compassionate Leave', code: 'CPL', daysPerYear: 3, countingAllDay: true, requiredDocument: true, eligibility: 'All', maxOccurrences: null, isActive: true },
    { id: 5, name: 'Marriage Leave', code: 'MRL', daysPerYear: 3, countingAllDay: true, requiredDocument: true, eligibility: 'All', maxOccurrences: 1, isActive: true },
    { id: 6, name: 'Study Leave', code: 'STL', daysPerYear: null, countingAllDay: true, requiredDocument: true, eligibility: 'All', maxOccurrences: null, isActive: false },
    { id: 7, name: 'Examination Leave', code: 'EXL', daysPerYear: 5, countingAllDay: true, requiredDocument: true, eligibility: 'All', maxOccurrences: null, isActive: true },
]);

const searchQuery = ref('');
const statusFilter = ref<'all' | 'active' | 'inactive'>('all');

const filteredLeaves = computed(() => {
    return otherLeaves.value.filter((l) => {
        const matchesSearch = l.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            l.code.toLowerCase().includes(searchQuery.value.toLowerCase());
        const matchesStatus = statusFilter.value === 'all' ||
            (statusFilter.value === 'active' && l.isActive) ||
            (statusFilter.value === 'inactive' && !l.isActive);
        return matchesSearch && matchesStatus;
    });
});

const dialogOpen = ref(false);
const editingLeave = ref<OtherLeaveEntitlement | null>(null);
const formData = ref({
    name: '', code: '', daysPerYear: null as number | null,
    countingAllDay: true, requiredDocument: true,
    eligibility: 'All' as 'All' | 'Male' | 'Female' | 'Married',
    maxOccurrences: null as number | null, isActive: true,
});

function openAddDialog() {
    editingLeave.value = null;
    formData.value = { name: '', code: '', daysPerYear: 3, countingAllDay: true, requiredDocument: true, eligibility: 'All', maxOccurrences: null, isActive: true };
    dialogOpen.value = true;
}

function openEditDialog(leave: OtherLeaveEntitlement) {
    editingLeave.value = leave;
    formData.value = { ...leave };
    dialogOpen.value = true;
}

function saveLeave() {
    if (editingLeave.value) {
        const idx = otherLeaves.value.findIndex(l => l.id === editingLeave.value!.id);
        if (idx !== -1) otherLeaves.value[idx] = { ...editingLeave.value, ...formData.value };
    } else {
        const newId = Math.max(0, ...otherLeaves.value.map(l => l.id)) + 1;
        otherLeaves.value.push({ id: newId, ...formData.value });
    }
    dialogOpen.value = false;
}

function deleteLeave(leave: OtherLeaveEntitlement) {
    otherLeaves.value = otherLeaves.value.filter(l => l.id !== leave.id);
}
</script>

<template>
    <div class="mt-2">
        <div class="flex items-center justify-between gap-3 mb-3">
            <div class="flex-1">
                <div class="flex flex-wrap items-center gap-3 border-b p-4">
                    <div class="relative flex-1 min-w-[200px]">
                        <Search class="absolute left-3 top-1/2 -translate-y-1/2 size-4 text-muted-foreground" />
                        <Input v-model="searchQuery" placeholder="Search by name or code..." class="pl-9" />
                    </div>
                    <Select v-model="statusFilter">
                        <SelectTrigger class="w-full">
                            <SelectValue placeholder="All statuses" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="all">All statuses</SelectItem>
                            <SelectItem value="active">Active</SelectItem>
                            <SelectItem value="inactive">Inactive</SelectItem>
                        </SelectContent>
                    </Select>
                </div>
            </div>
            <Button @click="openAddDialog">
                <Plus class="size-4" />
                Add Other Leave
            </Button>
        </div>

        <AppDataCard title="Other Leave Records" icon="calendar" variant="section">
            <template #actions>
                <Badge variant="muted">{{ filteredLeaves.length }} of {{ otherLeaves.length }}</Badge>
            </template>

            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Code</TableHead>
                        <TableHead>Leave Name</TableHead>
                        <TableHead>Days/Year</TableHead>
                        <TableHead>Eligibility</TableHead>
                        <TableHead>Max Times</TableHead>
                        <TableHead>Doc</TableHead>
                        <TableHead>Status</TableHead>
                        <TableHead class="text-right">Actions</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="leave in filteredLeaves" :key="leave.id">
                        <TableCell class="font-mono font-semibold">{{ leave.code }}</TableCell>
                        <TableCell class="font-semibold">{{ leave.name }}</TableCell>
                        <TableCell class="text-muted-foreground">{{ leave.daysPerYear ?? 'Unlimited' }}</TableCell>
                        <TableCell>
                            <Badge variant="secondary">{{ leave.eligibility }}</Badge>
                        </TableCell>
                        <TableCell class="text-muted-foreground">
                            {{ leave.maxOccurrences ? `${leave.maxOccurrences}x lifetime` : 'No limit' }}
                        </TableCell>
                        <TableCell>
                            <Badge :variant="leave.requiredDocument ? 'default' : 'secondary'">
                                {{ leave.requiredDocument ? 'Required' : 'No' }}
                            </Badge>
                        </TableCell>
                        <TableCell>
                            <Badge :variant="leave.isActive ? 'default' : 'secondary'">
                                {{ leave.isActive ? 'Active' : 'Inactive' }}
                            </Badge>
                        </TableCell>
                        <TableCell class="text-right">
                            <div class="flex justify-end gap-1">
                                <Button variant="ghost" size="icon-sm" title="Edit leave" @click="openEditDialog(leave)">
                                    <Pencil class="size-4" />
                                </Button>
                                <Button variant="ghost" size="icon-sm" title="Delete leave" @click="deleteLeave(leave)">
                                    <Trash2 class="size-4 text-destructive" />
                                </Button>
                            </div>
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="filteredLeaves.length === 0">
                        <TableCell colspan="8" class="text-center text-muted-foreground py-8">
                            No other leaves found.
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </AppDataCard>

        <Dialog v-model:open="dialogOpen">
            <DialogContent class="max-w-lg">
                <DialogHeader>
                    <DialogTitle>{{ editingLeave ? 'Edit Other Leave' : 'Add Other Leave' }}</DialogTitle>
                    <DialogDescription>Define a special leave entitlement with eligibility and lifetime limits.</DialogDescription>
                </DialogHeader>
                <div class="space-y-4 py-2">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <Label for="ol-code">Code</Label>
                            <Input id="ol-code" v-model="formData.code" placeholder="e.g. MTL" />
                        </div>
                        <div class="space-y-2">
                            <Label for="ol-name">Leave Name</Label>
                            <Input id="ol-name" v-model="formData.name" placeholder="e.g. Maternity Leave" />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <Label for="ol-days">Days per Year (0 = unlimited)</Label>
                            <Input id="ol-days" type="number" min="0"
                                :model-value="formData.daysPerYear ?? 0"
                                @update:model-value="formData.daysPerYear = Number($event) === 0 ? null : Number($event)" />
                        </div>
                        <div class="space-y-2">
                            <Label for="ol-max">Max Times in Service (0 = no limit)</Label>
                            <Input id="ol-max" type="number" min="0"
                                :model-value="formData.maxOccurrences ?? 0"
                                @update:model-value="formData.maxOccurrences = Number($event) === 0 ? null : Number($event)" />
                        </div>
                    </div>
                    <div class="space-y-2">
                        <Label for="ol-elig">Eligibility</Label>
                        <Select v-model="formData.eligibility">
                            <SelectTrigger class="w-full">
                                <SelectValue placeholder="Select eligibility" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="All">All staff</SelectItem>
                                <SelectItem value="Male">Male only</SelectItem>
                                <SelectItem value="Female">Female only</SelectItem>
                                <SelectItem value="Married">Married only</SelectItem>
                            </SelectContent>
                        </Select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="flex items-center justify-between rounded-lg border p-3">
                            <div>
                                <Label for="ol-doc">Document Required</Label>
                                <p class="text-xs text-muted-foreground">Supporting letter, certificate, etc.</p>
                            </div>
                            <Switch id="ol-doc" :model-value="formData.requiredDocument" @update:model-value="formData.requiredDocument = $event" />
                        </div>
                        <div class="flex items-center justify-between rounded-lg border p-3">
                            <div>
                                <Label for="ol-allday">Counting All Day</Label>
                                <p class="text-xs text-muted-foreground">Includes weekends in duration.</p>
                            </div>
                            <Switch id="ol-allday" :model-value="formData.countingAllDay" @update:model-value="formData.countingAllDay = $event" />
                        </div>
                    </div>
                    <div class="flex items-center justify-between rounded-lg border p-3">
                        <div>
                            <Label for="ol-active">Active</Label>
                            <p class="text-xs text-muted-foreground">Inactive types can't be selected.</p>
                        </div>
                        <Switch id="ol-active" :model-value="formData.isActive" @update:model-value="formData.isActive = $event" />
                    </div>
                </div>
                <DialogFooter>
                    <Button variant="outline" @click="dialogOpen = false">Cancel</Button>
                    <Button @click="saveLeave" :disabled="!formData.name || !formData.code">
                        {{ editingLeave ? 'Update' : 'Add' }}
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </div>
</template>
