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

type LeaveType = {
    id: number;
    code: string;
    name: string;
    isActive: boolean;
    countingAllDay: boolean;
    requiredDocument: boolean;
    maxDays: number | null;
    minDaysAhead: number;
    unisex: boolean;
};

const leaveTypes = ref<LeaveType[]>([
    { id: 1, code: 'AL', name: 'Annual Leave', isActive: true, countingAllDay: true, requiredDocument: false, maxDays: 14, minDaysAhead: 3, unisex: true },
    { id: 2, code: 'MC', name: 'Medical Leave', isActive: true, countingAllDay: false, requiredDocument: true, maxDays: 14, minDaysAhead: 0, unisex: true },
    { id: 3, code: 'EL', name: 'Emergency Leave', isActive: true, countingAllDay: true, requiredDocument: false, maxDays: null, minDaysAhead: 0, unisex: true },
    { id: 4, code: 'MTL', name: 'Maternity Leave', isActive: true, countingAllDay: true, requiredDocument: true, maxDays: 60, minDaysAhead: 30, unisex: false },
    { id: 5, code: 'PTL', name: 'Paternity Leave', isActive: true, countingAllDay: true, requiredDocument: true, maxDays: 7, minDaysAhead: 0, unisex: true },
    { id: 6, code: 'UL', name: 'Unpaid Leave', isActive: true, countingAllDay: true, requiredDocument: false, maxDays: null, minDaysAhead: 7, unisex: true },
    { id: 7, code: 'HJ', name: 'Hajj Leave', isActive: false, countingAllDay: true, requiredDocument: true, maxDays: 40, minDaysAhead: 30, unisex: true },
]);

const searchQuery = ref('');
const statusFilter = ref<'all' | 'active' | 'inactive'>('all');

const filteredLeaveTypes = computed(() => {
    return leaveTypes.value.filter((l) => {
        const matchesSearch = l.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            l.code.toLowerCase().includes(searchQuery.value.toLowerCase());
        const matchesStatus = statusFilter.value === 'all' ||
            (statusFilter.value === 'active' && l.isActive) ||
            (statusFilter.value === 'inactive' && !l.isActive);
        return matchesSearch && matchesStatus;
    });
});

const dialogOpen = ref(false);
const editingLeaveType = ref<LeaveType | null>(null);
const formData = ref({
    code: '', name: '', isActive: true, countingAllDay: true,
    requiredDocument: false, maxDays: 0 as number | null, minDaysAhead: 0, unisex: true,
});

function openAddDialog() {
    editingLeaveType.value = null;
    formData.value = { code: '', name: '', isActive: true, countingAllDay: true, requiredDocument: false, maxDays: 0, minDaysAhead: 0, unisex: true };
    dialogOpen.value = true;
}

function openEditDialog(leaveType: LeaveType) {
    editingLeaveType.value = leaveType;
    formData.value = { ...leaveType };
    dialogOpen.value = true;
}

function saveLeaveType() {
    if (editingLeaveType.value) {
        const idx = leaveTypes.value.findIndex(l => l.id === editingLeaveType.value!.id);
        if (idx !== -1) leaveTypes.value[idx] = { ...editingLeaveType.value, ...formData.value };
    } else {
        const newId = Math.max(0, ...leaveTypes.value.map(l => l.id)) + 1;
        leaveTypes.value.push({ id: newId, ...formData.value });
    }
    dialogOpen.value = false;
}

function deleteLeaveType(leaveType: LeaveType) {
    leaveTypes.value = leaveTypes.value.filter(l => l.id !== leaveType.id);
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
                Add Leave Type
            </Button>
        </div>

        <AppDataCard title="Leave Type Records" icon="calendar" variant="section">
            <template #actions>
                <Badge variant="muted">{{ filteredLeaveTypes.length }} of {{ leaveTypes.length }}</Badge>
            </template>

            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Code</TableHead>
                        <TableHead>Leave Type</TableHead>
                        <TableHead>Max Days</TableHead>
                        <TableHead>Min Days Ahead</TableHead>
                        <TableHead>Doc Required</TableHead>
                        <TableHead>All Day</TableHead>
                        <TableHead>Status</TableHead>
                        <TableHead class="text-right">Actions</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="leaveType in filteredLeaveTypes" :key="leaveType.id">
                        <TableCell class="font-mono font-semibold">{{ leaveType.code }}</TableCell>
                        <TableCell class="font-semibold">{{ leaveType.name }}</TableCell>
                        <TableCell class="text-muted-foreground">{{ leaveType.maxDays ?? 'Unlimited' }}</TableCell>
                        <TableCell class="text-muted-foreground">{{ leaveType.minDaysAhead }}</TableCell>
                        <TableCell>
                            <Badge :variant="leaveType.requiredDocument ? 'default' : 'secondary'">
                                {{ leaveType.requiredDocument ? 'Yes' : 'No' }}
                            </Badge>
                        </TableCell>
                        <TableCell>
                            <Badge :variant="leaveType.countingAllDay ? 'default' : 'secondary'">
                                {{ leaveType.countingAllDay ? 'Yes' : 'No' }}
                            </Badge>
                        </TableCell>
                        <TableCell>
                            <Badge :variant="leaveType.isActive ? 'default' : 'secondary'">
                                {{ leaveType.isActive ? 'Active' : 'Inactive' }}
                            </Badge>
                        </TableCell>
                        <TableCell class="text-right">
                            <div class="flex justify-end gap-1">
                                <Button variant="ghost" size="icon-sm" @click="openEditDialog(leaveType)">
                                    <Pencil class="size-4" />
                                </Button>
                                <Button variant="ghost" size="icon-sm" @click="deleteLeaveType(leaveType)">
                                    <Trash2 class="size-4 text-destructive" />
                                </Button>
                            </div>
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="filteredLeaveTypes.length === 0">
                        <TableCell colspan="8" class="text-center text-muted-foreground py-8">
                            No leave types found.
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </AppDataCard>

        <Dialog v-model:open="dialogOpen">
            <DialogContent class="max-w-lg">
                <DialogHeader>
                    <DialogTitle>{{ editingLeaveType ? 'Edit Leave Type' : 'Add Leave Type' }}</DialogTitle>
                    <DialogDescription>Define rules for entitlement, documents, and application windows.</DialogDescription>
                </DialogHeader>
                <div class="space-y-4 py-2">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <Label for="lt-code">Code</Label>
                            <Input id="lt-code" v-model="formData.code" placeholder="e.g. AL" />
                        </div>
                        <div class="space-y-2">
                            <Label for="lt-name">Leave Type Name</Label>
                            <Input id="lt-name" v-model="formData.name" placeholder="e.g. Annual Leave" />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <Label for="lt-max">Max Days (0 = unlimited)</Label>
                            <Input id="lt-max" type="number" min="0"
                                :model-value="formData.maxDays === null ? 0 : formData.maxDays"
                                @update:model-value="formData.maxDays = $event === 0 ? null : Number($event)"
                            />
                        </div>
                        <div class="space-y-2">
                            <Label for="lt-min">Min Days Ahead to Apply</Label>
                            <Input id="lt-min" v-model.number="formData.minDaysAhead" type="number" min="0" />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="flex items-center justify-between rounded-lg border p-3">
                            <div>
                                <Label for="lt-doc">Document Required</Label>
                                <p class="text-xs text-muted-foreground">MC, supporting letter, etc.</p>
                            </div>
                            <Switch id="lt-doc" :model-value="formData.requiredDocument" @update:model-value="formData.requiredDocument = $event" />
                        </div>
                        <div class="flex items-center justify-between rounded-lg border p-3">
                            <div>
                                <Label for="lt-allday">Counting All Day</Label>
                                <p class="text-xs text-muted-foreground">Full-day counting vs half-day.</p>
                            </div>
                            <Switch id="lt-allday" :model-value="formData.countingAllDay" @update:model-value="formData.countingAllDay = $event" />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="flex items-center justify-between rounded-lg border p-3">
                            <div>
                                <Label for="lt-unisex">Unisex</Label>
                                <p class="text-xs text-muted-foreground">Available for all genders.</p>
                            </div>
                            <Switch id="lt-unisex" :model-value="formData.unisex" @update:model-value="formData.unisex = $event" />
                        </div>
                        <div class="flex items-center justify-between rounded-lg border p-3">
                            <div>
                                <Label for="lt-active">Active</Label>
                                <p class="text-xs text-muted-foreground">Inactive types can't be selected.</p>
                            </div>
                            <Switch id="lt-active" :model-value="formData.isActive" @update:model-value="formData.isActive = $event" />
                        </div>
                    </div>
                </div>
                <DialogFooter>
                    <Button variant="outline" @click="dialogOpen = false">Cancel</Button>
                    <Button @click="saveLeaveType" :disabled="!formData.name || !formData.code">
                        {{ editingLeaveType ? 'Update' : 'Add' }}
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </div>
</template>
