<script setup lang="ts">
import { ref, computed } from 'vue';
import { Plus, Pencil, Trash2, Search, Clock } from '@lucide/vue';
import AppDataCard from '@/Shared/Components/AppDataCard.vue';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';
import { Label } from '@/Shared/Components/ui/label';
import { Badge } from '@/Shared/Components/ui/badge';
import { Switch } from '@/Shared/Components/ui/switch';
import ModernTimeField from '../../../../Components/ModernTimeField.vue';
import {
    Table, TableBody, TableCell, TableHead, TableHeader, TableRow,
} from '@/Shared/Components/ui/table';
import {
    Dialog, DialogContent, DialogDescription, DialogFooter,
    DialogHeader, DialogTitle,
} from '@/Shared/Components/ui/dialog';

type Shift = {
    id: number;
    code: string;
    name: string;
    startTime: string;
    endTime: string;
    flexibleByHour: boolean;
    active: boolean;
};

const shifts = ref<Shift[]>([
    { id: 1, code: 'OFF', name: 'Office Hours', startTime: '08:30', endTime: '17:30', flexibleByHour: false, active: true },
    { id: 2, code: 'MOR', name: 'Morning Shift', startTime: '07:00', endTime: '15:00', flexibleByHour: false, active: true },
    { id: 3, code: 'EVE', name: 'Evening Shift', startTime: '15:00', endTime: '23:00', flexibleByHour: false, active: true },
    { id: 4, code: 'WKD', name: 'Weekend Duty', startTime: '08:00', endTime: '17:00', flexibleByHour: true, active: false },
    { id: 5, code: 'FLX', name: 'Flexible Hours', startTime: '08:00', endTime: '18:00', flexibleByHour: true, active: true },
]);

const searchQuery = ref('');

const filteredShifts = computed(() => {
    return shifts.value.filter((s) => {
        return s.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            s.code.toLowerCase().includes(searchQuery.value.toLowerCase());
    });
});

function formatTime(time: string): string {
    const [h, m] = time.split(':');
    const hour = parseInt(h);
    const ampm = hour >= 12 ? 'PM' : 'AM';
    const displayHour = hour > 12 ? hour - 12 : hour === 0 ? 12 : hour;
    return `${displayHour}:${m} ${ampm}`;
}

const dialogOpen = ref(false);
const editingShift = ref<Shift | null>(null);
const formData = ref({ code: '', name: '', startTime: '08:30', endTime: '17:30', flexibleByHour: false, active: true });

function openAddDialog() {
    editingShift.value = null;
    formData.value = { code: '', name: '', startTime: '08:30', endTime: '17:30', flexibleByHour: false, active: true };
    dialogOpen.value = true;
}

function openEditDialog(shift: Shift) {
    editingShift.value = shift;
    formData.value = { ...shift };
    dialogOpen.value = true;
}

function saveShift() {
    if (editingShift.value) {
        const idx = shifts.value.findIndex(s => s.id === editingShift.value!.id);
        if (idx !== -1) shifts.value[idx] = { ...editingShift.value, ...formData.value };
    } else {
        const newId = Math.max(0, ...shifts.value.map(s => s.id)) + 1;
        shifts.value.push({ id: newId, ...formData.value });
    }
    dialogOpen.value = false;
}

function deleteShift(shift: Shift) {
    shifts.value = shifts.value.filter(s => s.id !== shift.id);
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
                </div>
            </div>
            <Button @click="openAddDialog">
                <Plus class="size-4" />
                Add Shift
            </Button>
        </div>

        <AppDataCard title="Shift Records" icon="briefcase" variant="section">
            <template #actions>
                <Badge variant="muted">{{ filteredShifts.length }} of {{ shifts.length }}</Badge>
            </template>

            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Code</TableHead>
                        <TableHead>Shift Name</TableHead>
                        <TableHead>Start Time</TableHead>
                        <TableHead>End Time</TableHead>
                        <TableHead>Flexible</TableHead>
                        <TableHead>Status</TableHead>
                        <TableHead class="text-right">Actions</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="shift in filteredShifts" :key="shift.id">
                        <TableCell class="font-mono font-semibold">{{ shift.code }}</TableCell>
                        <TableCell class="font-semibold">{{ shift.name }}</TableCell>
                        <TableCell>
                            <span class="inline-flex items-center gap-1.5">
                                <Clock class="size-3.5 text-muted-foreground" />
                                {{ formatTime(shift.startTime) }}
                            </span>
                        </TableCell>
                        <TableCell>
                            <span class="inline-flex items-center gap-1.5">
                                <Clock class="size-3.5 text-muted-foreground" />
                                {{ formatTime(shift.endTime) }}
                            </span>
                        </TableCell>
                        <TableCell>
                            <Badge :variant="shift.flexibleByHour ? 'default' : 'secondary'">
                                {{ shift.flexibleByHour ? 'Flexible' : 'Fixed' }}
                            </Badge>
                        </TableCell>
                        <TableCell>
                            <Badge :variant="shift.active ? 'default' : 'secondary'">
                                {{ shift.active ? 'Active' : 'Inactive' }}
                            </Badge>
                        </TableCell>
                        <TableCell class="text-right">
                            <div class="flex justify-end gap-1">
                                <Button variant="ghost" size="icon-sm" @click="openEditDialog(shift)">
                                    <Pencil class="size-4" />
                                </Button>
                                <Button variant="ghost" size="icon-sm" @click="deleteShift(shift)">
                                    <Trash2 class="size-4 text-destructive" />
                                </Button>
                            </div>
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="filteredShifts.length === 0">
                        <TableCell colspan="7" class="text-center text-muted-foreground py-8">
                            No shifts found.
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </AppDataCard>

        <Dialog v-model:open="dialogOpen">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>{{ editingShift ? 'Edit Shift' : 'Add Shift' }}</DialogTitle>
                    <DialogDescription>Define working hours and flexibility for attendance tracking.</DialogDescription>
                </DialogHeader>
                <div class="space-y-4 py-2">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <Label for="sh-code">Code</Label>
                            <Input id="sh-code" v-model="formData.code" placeholder="e.g. OFF" />
                        </div>
                        <div class="space-y-2">
                            <Label for="sh-name">Shift Name</Label>
                            <Input id="sh-name" v-model="formData.name" placeholder="e.g. Office Hours" />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <ModernTimeField v-model="formData.startTime" label="Start Time" />
                        <ModernTimeField v-model="formData.endTime" label="End Time" />
                    </div>
                    <div class="flex items-center justify-between rounded-lg border p-3">
                        <div>
                            <Label for="sh-flex">Flexible by hour</Label>
                            <p class="text-xs text-muted-foreground">Allows employees to flex start/end within a range.</p>
                        </div>
                        <Switch id="sh-flex" :model-value="formData.flexibleByHour" @update:model-value="formData.flexibleByHour = $event" />
                    </div>
                    <div class="flex items-center justify-between rounded-lg border p-3">
                        <div>
                            <Label for="sh-active">Active</Label>
                            <p class="text-xs text-muted-foreground">Inactive shifts can't be assigned to employees.</p>
                        </div>
                        <Switch id="sh-active" :model-value="formData.active" @update:model-value="formData.active = $event" />
                    </div>
                </div>
                <DialogFooter>
                    <Button variant="outline" @click="dialogOpen = false">Cancel</Button>
                    <Button @click="saveShift">{{ editingShift ? 'Update' : 'Add' }}</Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </div>
</template>
