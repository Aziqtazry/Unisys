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

type Position = {
    id: number;
    code: string;
    name: string;
    active: boolean;
};

const positions = ref<Position[]>([
    { id: 1, code: 'SHRO', name: 'Senior HR Officer', active: true },
    { id: 2, code: 'HRO', name: 'HR Officer', active: true },
    { id: 3, code: 'SL', name: 'Senior Lecturer', active: true },
    { id: 4, code: 'L', name: 'Lecturer', active: true },
    { id: 5, code: 'FE', name: 'Finance Executive', active: true },
    { id: 6, code: 'FO', name: 'Facilities Officer', active: true },
    { id: 7, code: 'AO', name: 'Admin Officer', active: false },
]);

const searchQuery = ref('');
const statusFilter = ref<'all' | 'active' | 'inactive'>('all');

const filteredPositions = computed(() => {
    return positions.value.filter((p) => {
        const matchesSearch = p.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            p.code.toLowerCase().includes(searchQuery.value.toLowerCase());
        const matchesStatus = statusFilter.value === 'all' ||
            (statusFilter.value === 'active' && p.active) ||
            (statusFilter.value === 'inactive' && !p.active);
        return matchesSearch && matchesStatus;
    });
});

const dialogOpen = ref(false);
const editingPosition = ref<Position | null>(null);
const formData = ref({ code: '', name: '', active: true });

function openAddDialog() {
    editingPosition.value = null;
    formData.value = { code: '', name: '', active: true };
    dialogOpen.value = true;
}

function openEditDialog(position: Position) {
    editingPosition.value = position;
    formData.value = { ...position };
    dialogOpen.value = true;
}

function savePosition() {
    if (editingPosition.value) {
        const idx = positions.value.findIndex(p => p.id === editingPosition.value!.id);
        if (idx !== -1) positions.value[idx] = { ...editingPosition.value, ...formData.value };
    } else {
        const newId = Math.max(0, ...positions.value.map(p => p.id)) + 1;
        positions.value.push({ id: newId, ...formData.value });
    }
    dialogOpen.value = false;
}

function deletePosition(position: Position) {
    positions.value = positions.value.filter(p => p.id !== position.id);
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
                Add Position
            </Button>
        </div>

        <AppDataCard title="Position Records" icon="briefcase" variant="section">
            <template #actions>
                <Badge variant="muted">{{ filteredPositions.length }} of {{ positions.length }}</Badge>
            </template>

            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Code</TableHead>
                        <TableHead>Position Name</TableHead>
                        <TableHead>Status</TableHead>
                        <TableHead class="text-right">Actions</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="position in filteredPositions" :key="position.id">
                        <TableCell class="font-mono font-semibold">{{ position.code }}</TableCell>
                        <TableCell class="font-semibold">{{ position.name }}</TableCell>
                        <TableCell>
                            <Badge :variant="position.active ? 'default' : 'secondary'">
                                {{ position.active ? 'Active' : 'Inactive' }}
                            </Badge>
                        </TableCell>
                        <TableCell class="text-right">
                            <div class="flex justify-end gap-1">
                                <Button variant="ghost" size="icon-sm" @click="openEditDialog(position)">
                                    <Pencil class="size-4" />
                                </Button>
                                <Button variant="ghost" size="icon-sm" @click="deletePosition(position)">
                                    <Trash2 class="size-4 text-destructive" />
                                </Button>
                            </div>
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="filteredPositions.length === 0">
                        <TableCell colspan="4" class="text-center text-muted-foreground py-8">
                            No positions found.
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </AppDataCard>

        <Dialog v-model:open="dialogOpen">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>{{ editingPosition ? 'Edit Position' : 'Add Position' }}</DialogTitle>
                    <DialogDescription>Position titles assigned to employees in their employment records.</DialogDescription>
                </DialogHeader>
                <div class="space-y-4 py-2">
                    <div class="space-y-2">
                        <Label for="pos-code">Code</Label>
                        <Input id="pos-code" v-model="formData.code" placeholder="e.g. SHRO" />
                    </div>
                    <div class="space-y-2">
                        <Label for="pos-name">Position Name</Label>
                        <Input id="pos-name" v-model="formData.name" placeholder="e.g. Senior HR Officer" />
                    </div>
                    <div class="flex items-center justify-between rounded-lg border p-3">
                        <div>
                            <Label for="pos-active">Active</Label>
                            <p class="text-xs text-muted-foreground">Inactive positions can't be assigned to new employees.</p>
                        </div>
                        <Switch id="pos-active" :model-value="formData.active" @update:model-value="formData.active = $event" />
                    </div>
                </div>
                <DialogFooter>
                    <Button variant="outline" @click="dialogOpen = false">Cancel</Button>
                    <Button @click="savePosition">{{ editingPosition ? 'Update' : 'Add' }}</Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </div>
</template>
