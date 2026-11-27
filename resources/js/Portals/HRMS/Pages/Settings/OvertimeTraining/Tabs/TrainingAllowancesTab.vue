<script setup lang="ts">
import { ref, computed } from 'vue';
import { Plus, Pencil, Trash2, Search } from '@lucide/vue';
import AppDataCard from '@/Shared/Components/AppDataCard.vue';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';
import { Label } from '@/Shared/Components/ui/label';
import { Badge } from '@/Shared/Components/ui/badge';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/Shared/Components/ui/select';
import {
    Table, TableBody, TableCell, TableHead, TableHeader, TableRow,
} from '@/Shared/Components/ui/table';
import {
    Dialog, DialogContent, DialogDescription, DialogFooter,
    DialogHeader, DialogTitle,
} from '@/Shared/Components/ui/dialog';

type TrainingAllowance = {
    id: number;
    jobGrade: string;
    gradeName: string;
    limitAmount: number;
    maxClaimsPerYear: number;
    payType: 'reimbursement' | 'advance' | 'both';
};

const allowances = ref<TrainingAllowance[]>([
    { id: 1, jobGrade: 'N54', gradeName: 'Professor', limitAmount: 8000, maxClaimsPerYear: 4, payType: 'both' },
    { id: 2, jobGrade: 'N44', gradeName: 'Senior Lecturer', limitAmount: 5000, maxClaimsPerYear: 3, payType: 'both' },
    { id: 3, jobGrade: 'N41', gradeName: 'Lecturer', limitAmount: 3500, maxClaimsPerYear: 2, payType: 'reimbursement' },
    { id: 4, jobGrade: 'A28', gradeName: 'Senior Executive', limitAmount: 2500, maxClaimsPerYear: 2, payType: 'reimbursement' },
    { id: 5, jobGrade: 'A22', gradeName: 'Executive', limitAmount: 1500, maxClaimsPerYear: 1, payType: 'reimbursement' },
    { id: 6, jobGrade: 'S14', gradeName: 'Support Staff', limitAmount: 800, maxClaimsPerYear: 1, payType: 'reimbursement' },
]);

const searchQuery = ref('');

const filteredAllowances = computed(() => {
    return allowances.value.filter((a) =>
        a.jobGrade.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
        a.gradeName.toLowerCase().includes(searchQuery.value.toLowerCase()),
    );
});

const dialogOpen = ref(false);
const editingAllowance = ref<TrainingAllowance | null>(null);
const formData = ref({
    jobGrade: '', gradeName: '', limitAmount: 1000, maxClaimsPerYear: 1,
    payType: 'reimbursement' as 'reimbursement' | 'advance' | 'both',
});

function openAddDialog() {
    editingAllowance.value = null;
    formData.value = { jobGrade: '', gradeName: '', limitAmount: 1000, maxClaimsPerYear: 1, payType: 'reimbursement' };
    dialogOpen.value = true;
}

function openEditDialog(allowance: TrainingAllowance) {
    editingAllowance.value = allowance;
    formData.value = { ...allowance };
    dialogOpen.value = true;
}

function saveAllowance() {
    if (editingAllowance.value) {
        const idx = allowances.value.findIndex(a => a.id === editingAllowance.value!.id);
        if (idx !== -1) allowances.value[idx] = { ...editingAllowance.value, ...formData.value };
    } else {
        const newId = Math.max(0, ...allowances.value.map(a => a.id)) + 1;
        allowances.value.push({ id: newId, ...formData.value });
    }
    dialogOpen.value = false;
}

function deleteAllowance(allowance: TrainingAllowance) {
    allowances.value = allowances.value.filter(a => a.id !== allowance.id);
}

const payTypeLabel: Record<string, string> = {
    reimbursement: 'Reimbursement',
    advance: 'Advance',
    both: 'Advance / Reimbursement',
};
</script>

<template>
    <div class="mt-2">
        <div class="flex items-center justify-between gap-3 mb-3">
            <div class="flex-1">
                <div class="flex flex-wrap items-center gap-3 border-b p-4">
                    <div class="relative flex-1 min-w-[200px]">
                        <Search class="absolute left-3 top-1/2 -translate-y-1/2 size-4 text-muted-foreground" />
                        <Input v-model="searchQuery" placeholder="Search by job grade..." class="pl-9" />
                    </div>
                </div>
            </div>
            <Button @click="openAddDialog">
                <Plus class="size-4" />
                Add Allowance
            </Button>
        </div>

        <AppDataCard title="Training Allowance by Job Grade" icon="graduation" variant="section">
            <template #actions>
                <Badge variant="muted">{{ filteredAllowances.length }} of {{ allowances.length }}</Badge>
            </template>

            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Job Grade</TableHead>
                        <TableHead>Grade Name</TableHead>
                        <TableHead>Annual Limit</TableHead>
                        <TableHead>Max Claims/Year</TableHead>
                        <TableHead>Pay Type</TableHead>
                        <TableHead class="text-right">Actions</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="allowance in filteredAllowances" :key="allowance.id">
                        <TableCell class="font-mono font-semibold">{{ allowance.jobGrade }}</TableCell>
                        <TableCell class="font-semibold">{{ allowance.gradeName }}</TableCell>
                        <TableCell>RM {{ allowance.limitAmount.toLocaleString() }}</TableCell>
                        <TableCell class="text-muted-foreground">{{ allowance.maxClaimsPerYear }}</TableCell>
                        <TableCell>
                            <Badge variant="secondary">{{ payTypeLabel[allowance.payType] }}</Badge>
                        </TableCell>
                        <TableCell class="text-right">
                            <div class="flex justify-end gap-1">
                                <Button variant="ghost" size="icon-sm" title="Edit allowance" @click="openEditDialog(allowance)">
                                    <Pencil class="size-4" />
                                </Button>
                                <Button variant="ghost" size="icon-sm" title="Delete allowance" @click="deleteAllowance(allowance)">
                                    <Trash2 class="size-4 text-destructive" />
                                </Button>
                            </div>
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="filteredAllowances.length === 0">
                        <TableCell colspan="6" class="text-center text-muted-foreground py-8">
                            No training allowances found.
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </AppDataCard>

        <Dialog v-model:open="dialogOpen">
            <DialogContent class="max-w-lg">
                <DialogHeader>
                    <DialogTitle>{{ editingAllowance ? 'Edit Training Allowance' : 'Add Training Allowance' }}</DialogTitle>
                    <DialogDescription>Set the annual training budget and claim rules for a job grade.</DialogDescription>
                </DialogHeader>
                <div class="space-y-4 py-2">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <Label for="ta-grade">Job Grade</Label>
                            <Input id="ta-grade" v-model="formData.jobGrade" placeholder="e.g. N44" />
                        </div>
                        <div class="space-y-2">
                            <Label for="ta-name">Grade Name</Label>
                            <Input id="ta-name" v-model="formData.gradeName" placeholder="e.g. Senior Lecturer" />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <Label for="ta-limit">Annual Limit (RM)</Label>
                            <Input id="ta-limit" v-model.number="formData.limitAmount" type="number" min="0" step="100" />
                        </div>
                        <div class="space-y-2">
                            <Label for="ta-max">Max Claims per Year</Label>
                            <Input id="ta-max" v-model.number="formData.maxClaimsPerYear" type="number" min="1" />
                        </div>
                    </div>
                    <div class="space-y-2">
                        <Label for="ta-pay">Pay Type</Label>
                        <Select v-model="formData.payType">
                            <SelectTrigger class="w-full">
                                <SelectValue placeholder="Select pay type" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="reimbursement">Reimbursement only</SelectItem>
                                <SelectItem value="advance">Advance only</SelectItem>
                                <SelectItem value="both">Advance / Reimbursement</SelectItem>
                            </SelectContent>
                        </Select>
                    </div>
                </div>
                <DialogFooter>
                    <Button variant="outline" @click="dialogOpen = false">Cancel</Button>
                    <Button @click="saveAllowance" :disabled="!formData.jobGrade || !formData.gradeName || formData.limitAmount <= 0">
                        {{ editingAllowance ? 'Update' : 'Add' }}
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </div>
</template>
