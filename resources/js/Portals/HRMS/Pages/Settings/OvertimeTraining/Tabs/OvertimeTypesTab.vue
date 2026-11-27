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

type OvertimeType = {
    id: number;
    name: string;
    code: string;
    minHours: number;
    maxHours: number;
    rate: number;
    rateBasis: 'hourly' | 'flat';
    isActive: boolean;
};

const overtimeTypes = ref<OvertimeType[]>([
    { id: 1, name: 'Normal Day Overtime', code: 'OT-N', minHours: 1, maxHours: 4, rate: 1.5, rateBasis: 'hourly', isActive: true },
    { id: 2, name: 'Rest Day Overtime', code: 'OT-R', minHours: 1, maxHours: 8, rate: 2.0, rateBasis: 'hourly', isActive: true },
    { id: 3, name: 'Public Holiday Overtime', code: 'OT-PH', minHours: 1, maxHours: 8, rate: 3.0, rateBasis: 'hourly', isActive: true },
    { id: 4, name: 'Emergency Call-Out', code: 'OT-EC', minHours: 2, maxHours: 12, rate: 80, rateBasis: 'flat', isActive: false },
]);

const searchQuery = ref('');
const statusFilter = ref<'all' | 'active' | 'inactive'>('all');

const filteredTypes = computed(() => {
    return overtimeTypes.value.filter((t) => {
        const matchesSearch = t.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            t.code.toLowerCase().includes(searchQuery.value.toLowerCase());
        const matchesStatus = statusFilter.value === 'all' ||
            (statusFilter.value === 'active' && t.isActive) ||
            (statusFilter.value === 'inactive' && !t.isActive);
        return matchesSearch && matchesStatus;
    });
});

const dialogOpen = ref(false);
const editingType = ref<OvertimeType | null>(null);
const formData = ref({
    name: '', code: '', minHours: 1, maxHours: 4, rate: 1.5,
    rateBasis: 'hourly' as 'hourly' | 'flat', isActive: true,
});

function openAddDialog() {
    editingType.value = null;
    formData.value = { name: '', code: '', minHours: 1, maxHours: 4, rate: 1.5, rateBasis: 'hourly', isActive: true };
    dialogOpen.value = true;
}

function openEditDialog(type: OvertimeType) {
    editingType.value = type;
    formData.value = { ...type };
    dialogOpen.value = true;
}

function saveType() {
    if (editingType.value) {
        const idx = overtimeTypes.value.findIndex(t => t.id === editingType.value!.id);
        if (idx !== -1) overtimeTypes.value[idx] = { ...editingType.value, ...formData.value };
    } else {
        const newId = Math.max(0, ...overtimeTypes.value.map(t => t.id)) + 1;
        overtimeTypes.value.push({ id: newId, ...formData.value });
    }
    dialogOpen.value = false;
}

function deleteType(type: OvertimeType) {
    overtimeTypes.value = overtimeTypes.value.filter(t => t.id !== type.id);
}

function formatRate(type: OvertimeType): string {
    return type.rateBasis === 'hourly' ? `${type.rate}x hourly` : `RM ${type.rate.toFixed(2)} flat`;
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
                Add Overtime Type
            </Button>
        </div>

        <AppDataCard title="Overtime Type Records" icon="clock" variant="section">
            <template #actions>
                <Badge variant="muted">{{ filteredTypes.length }} of {{ overtimeTypes.length }}</Badge>
            </template>

            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Code</TableHead>
                        <TableHead>Overtime Type</TableHead>
                        <TableHead>Hour Range</TableHead>
                        <TableHead>Rate</TableHead>
                        <TableHead>Status</TableHead>
                        <TableHead class="text-right">Actions</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="type in filteredTypes" :key="type.id">
                        <TableCell class="font-mono font-semibold">{{ type.code }}</TableCell>
                        <TableCell class="font-semibold">{{ type.name }}</TableCell>
                        <TableCell class="text-muted-foreground">{{ type.minHours }}–{{ type.maxHours }} hrs</TableCell>
                        <TableCell>
                            <Badge variant="secondary">{{ formatRate(type) }}</Badge>
                        </TableCell>
                        <TableCell>
                            <Badge :variant="type.isActive ? 'default' : 'secondary'">
                                {{ type.isActive ? 'Active' : 'Inactive' }}
                            </Badge>
                        </TableCell>
                        <TableCell class="text-right">
                            <div class="flex justify-end gap-1">
                                <Button variant="ghost" size="icon-sm" title="Edit overtime type" @click="openEditDialog(type)">
                                    <Pencil class="size-4" />
                                </Button>
                                <Button variant="ghost" size="icon-sm" title="Delete overtime type" @click="deleteType(type)">
                                    <Trash2 class="size-4 text-destructive" />
                                </Button>
                            </div>
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="filteredTypes.length === 0">
                        <TableCell colspan="6" class="text-center text-muted-foreground py-8">
                            No overtime types found.
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </AppDataCard>

        <Dialog v-model:open="dialogOpen">
            <DialogContent class="max-w-lg">
                <DialogHeader>
                    <DialogTitle>{{ editingType ? 'Edit Overtime Type' : 'Add Overtime Type' }}</DialogTitle>
                    <DialogDescription>Set claimable hour limits and the pay rate for this overtime category.</DialogDescription>
                </DialogHeader>
                <div class="space-y-4 py-2">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <Label for="ot-code">Code</Label>
                            <Input id="ot-code" v-model="formData.code" placeholder="e.g. OT-N" />
                        </div>
                        <div class="space-y-2">
                            <Label for="ot-name">Type Name</Label>
                            <Input id="ot-name" v-model="formData.name" placeholder="e.g. Normal Day Overtime" />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <Label for="ot-min">Min Hours per Claim</Label>
                            <Input id="ot-min" v-model.number="formData.minHours" type="number" min="0" step="0.5" />
                        </div>
                        <div class="space-y-2">
                            <Label for="ot-max">Max Hours per Claim</Label>
                            <Input id="ot-max" v-model.number="formData.maxHours" type="number" min="0" step="0.5" />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <Label for="ot-basis">Rate Basis</Label>
                            <Select v-model="formData.rateBasis">
                                <SelectTrigger class="w-full">
                                    <SelectValue placeholder="Select rate basis" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="hourly">Hourly multiplier</SelectItem>
                                    <SelectItem value="flat">Flat amount (RM)</SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                        <div class="space-y-2">
                            <Label for="ot-rate">{{ formData.rateBasis === 'hourly' ? 'Hourly Multiplier (x)' : 'Flat Amount (RM)' }}</Label>
                            <Input id="ot-rate" v-model.number="formData.rate" type="number" min="0" step="0.1" />
                        </div>
                    </div>
                    <div class="flex items-center justify-between rounded-lg border p-3">
                        <div>
                            <Label for="ot-active">Active</Label>
                            <p class="text-xs text-muted-foreground">Inactive types can't be selected in claims.</p>
                        </div>
                        <Switch id="ot-active" :model-value="formData.isActive" @update:model-value="formData.isActive = $event" />
                    </div>
                </div>
                <DialogFooter>
                    <Button variant="outline" @click="dialogOpen = false">Cancel</Button>
                    <Button @click="saveType" :disabled="!formData.name || !formData.code || formData.maxHours < formData.minHours">
                        {{ editingType ? 'Update' : 'Add' }}
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </div>
</template>
