<script setup lang="ts">
import HRMSLayout from '../../../Layouts/HRMSLayout.vue';
import { ref, computed } from 'vue';
import { Plus, Pencil, Trash2, Search } from '@lucide/vue';
import AppDataCard from '@/Shared/Components/AppDataCard.vue';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';
import { Label } from '@/Shared/Components/ui/label';
import { Badge } from '@/Shared/Components/ui/badge';
import {
    Table, TableBody, TableCell, TableHead, TableHeader, TableRow,
} from '@/Shared/Components/ui/table';
import {
    Dialog, DialogContent, DialogDescription, DialogFooter,
    DialogHeader, DialogTitle,
} from '@/Shared/Components/ui/dialog';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/Shared/Components/ui/select';

type BenefitRule = {
    id: number;
    benefitType: string;
    jobGrade: string;
    gradeName: string;
    maritalStatus: 'All' | 'Single' | 'Married';
    annualLimit: number;
    perVisitLimit: number | null;
    coversFamily: boolean;
};

const benefitRules = ref<BenefitRule[]>([
    { id: 1, benefitType: 'Outpatient', jobGrade: 'N54', gradeName: 'Professor', maritalStatus: 'All', annualLimit: 5000, perVisitLimit: null, coversFamily: true },
    { id: 2, benefitType: 'Outpatient', jobGrade: 'N44', gradeName: 'Senior Lecturer', maritalStatus: 'All', annualLimit: 3500, perVisitLimit: null, coversFamily: true },
    { id: 3, benefitType: 'Outpatient', jobGrade: 'A28', gradeName: 'Senior Executive', maritalStatus: 'Married', annualLimit: 2500, perVisitLimit: 150, coversFamily: true },
    { id: 4, benefitType: 'Outpatient', jobGrade: 'A28', gradeName: 'Senior Executive', maritalStatus: 'Single', annualLimit: 1800, perVisitLimit: 150, coversFamily: false },
    { id: 5, benefitType: 'Dental', jobGrade: 'All Grades', gradeName: 'All staff', maritalStatus: 'All', annualLimit: 800, perVisitLimit: 300, coversFamily: false },
    { id: 6, benefitType: 'Optical', jobGrade: 'All Grades', gradeName: 'All staff', maritalStatus: 'All', annualLimit: 600, perVisitLimit: null, coversFamily: false },
    { id: 7, benefitType: 'Hospitalization', jobGrade: 'N41', gradeName: 'Lecturer', maritalStatus: 'All', annualLimit: 20000, perVisitLimit: null, coversFamily: true },
    { id: 8, benefitType: 'Maternity', jobGrade: 'All Grades', gradeName: 'All staff', maritalStatus: 'Married', annualLimit: 3000, perVisitLimit: null, coversFamily: false },
]);

const searchQuery = ref('');
const typeFilter = ref('all');

const benefitTypes = computed(() => [...new Set(benefitRules.value.map(b => b.benefitType))]);

const filteredRules = computed(() => {
    return benefitRules.value.filter((b) => {
        const matchesSearch = b.benefitType.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            b.jobGrade.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            b.gradeName.toLowerCase().includes(searchQuery.value.toLowerCase());
        const matchesType = typeFilter.value === 'all' || b.benefitType === typeFilter.value;
        return matchesSearch && matchesType;
    });
});

const dialogOpen = ref(false);
const editingRule = ref<BenefitRule | null>(null);
const formData = ref({
    benefitType: '', jobGrade: '', gradeName: '',
    maritalStatus: 'All' as 'All' | 'Single' | 'Married',
    annualLimit: 1000, perVisitLimit: null as number | null, coversFamily: false,
});

function openAddDialog() {
    editingRule.value = null;
    formData.value = { benefitType: '', jobGrade: '', gradeName: '', maritalStatus: 'All', annualLimit: 1000, perVisitLimit: null, coversFamily: false };
    dialogOpen.value = true;
}

function openEditDialog(rule: BenefitRule) {
    editingRule.value = rule;
    formData.value = { ...rule };
    dialogOpen.value = true;
}

function saveRule() {
    if (editingRule.value) {
        const idx = benefitRules.value.findIndex(b => b.id === editingRule.value!.id);
        if (idx !== -1) benefitRules.value[idx] = { ...editingRule.value, ...formData.value };
    } else {
        const newId = Math.max(0, ...benefitRules.value.map(b => b.id)) + 1;
        benefitRules.value.push({ id: newId, ...formData.value });
    }
    dialogOpen.value = false;
}

function deleteRule(rule: BenefitRule) {
    benefitRules.value = benefitRules.value.filter(b => b.id !== rule.id);
}
</script>

<template>
    <HRMSLayout title="Medical Benefits">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Medical Benefits</h1>
                <p class="mt-1 text-sm text-muted-foreground">Claim entitlement matrix by benefit type, job grade, and marital status.</p>
            </div>
            <Button @click="openAddDialog">
                <Plus class="size-4" />
                Add Benefit Rule
            </Button>
        </div>

        <AppDataCard title="Benefit Entitlement Rules" icon="heart" variant="section" class="mt-6">
            <template #actions>
                <Badge variant="muted">{{ filteredRules.length }} of {{ benefitRules.length }}</Badge>
            </template>

            <div class="flex flex-wrap items-center gap-3 border-b p-4">
                <div class="relative flex-1 min-w-[200px]">
                    <Search class="absolute left-3 top-1/2 -translate-y-1/2 size-4 text-muted-foreground" />
                    <Input v-model="searchQuery" placeholder="Search by type, grade, or name..." class="pl-9" />
                </div>
                <Select v-model="typeFilter">
                    <SelectTrigger class="w-full">
                        <SelectValue placeholder="All benefit types" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all">All benefit types</SelectItem>
                        <SelectItem v-for="t in benefitTypes" :key="t" :value="t">{{ t }}</SelectItem>
                    </SelectContent>
                </Select>
            </div>

            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Benefit Type</TableHead>
                        <TableHead>Job Grade</TableHead>
                        <TableHead>Marital Status</TableHead>
                        <TableHead>Annual Limit</TableHead>
                        <TableHead>Per-Visit Cap</TableHead>
                        <TableHead>Family</TableHead>
                        <TableHead class="text-right">Actions</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="rule in filteredRules" :key="rule.id">
                        <TableCell>
                            <Badge variant="default">{{ rule.benefitType }}</Badge>
                        </TableCell>
                        <TableCell>
                            <span class="font-mono font-semibold">{{ rule.jobGrade }}</span>
                            <span class="ml-2 text-sm text-muted-foreground">{{ rule.gradeName }}</span>
                        </TableCell>
                        <TableCell class="text-muted-foreground">{{ rule.maritalStatus }}</TableCell>
                        <TableCell>RM {{ rule.annualLimit.toLocaleString() }}</TableCell>
                        <TableCell class="text-muted-foreground">
                            {{ rule.perVisitLimit ? `RM ${rule.perVisitLimit.toLocaleString()}` : 'No cap' }}
                        </TableCell>
                        <TableCell>
                            <Badge :variant="rule.coversFamily ? 'default' : 'secondary'">
                                {{ rule.coversFamily ? 'Covered' : 'Staff only' }}
                            </Badge>
                        </TableCell>
                        <TableCell class="text-right">
                            <div class="flex justify-end gap-1">
                                <Button variant="ghost" size="icon-sm" title="Edit rule" @click="openEditDialog(rule)">
                                    <Pencil class="size-4" />
                                </Button>
                                <Button variant="ghost" size="icon-sm" title="Delete rule" @click="deleteRule(rule)">
                                    <Trash2 class="size-4 text-destructive" />
                                </Button>
                            </div>
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="filteredRules.length === 0">
                        <TableCell colspan="7" class="text-center text-muted-foreground py-8">
                            No benefit rules found.
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </AppDataCard>

        <Dialog v-model:open="dialogOpen">
            <DialogContent class="max-w-lg">
                <DialogHeader>
                    <DialogTitle>{{ editingRule ? 'Edit Benefit Rule' : 'Add Benefit Rule' }}</DialogTitle>
                    <DialogDescription>One rule per benefit type + grade + marital status combination.</DialogDescription>
                </DialogHeader>
                <div class="space-y-4 py-2">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <Label for="bf-type">Benefit Type</Label>
                            <Input id="bf-type" v-model="formData.benefitType" placeholder="e.g. Outpatient" list="benefit-type-list" />
                            <datalist id="benefit-type-list">
                                <option v-for="t in benefitTypes" :key="t" :value="t" />
                            </datalist>
                        </div>
                        <div class="space-y-2">
                            <Label for="bf-marital">Marital Status</Label>
                            <Select v-model="formData.maritalStatus">
                                <SelectTrigger class="w-full">
                                    <SelectValue placeholder="Select marital status" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="All">All</SelectItem>
                                    <SelectItem value="Single">Single</SelectItem>
                                    <SelectItem value="Married">Married</SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <Label for="bf-grade">Job Grade</Label>
                            <Input id="bf-grade" v-model="formData.jobGrade" placeholder="e.g. N44 or All Grades" />
                        </div>
                        <div class="space-y-2">
                            <Label for="bf-gname">Grade Label</Label>
                            <Input id="bf-gname" v-model="formData.gradeName" placeholder="e.g. Senior Lecturer" />
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <Label for="bf-annual">Annual Limit (RM)</Label>
                            <Input id="bf-annual" v-model.number="formData.annualLimit" type="number" min="0" step="100" />
                        </div>
                        <div class="space-y-2">
                            <Label for="bf-visit">Per-Visit Cap (RM, 0 = none)</Label>
                            <Input id="bf-visit" type="number" min="0" step="50"
                                :model-value="formData.perVisitLimit ?? 0"
                                @update:model-value="formData.perVisitLimit = Number($event) === 0 ? null : Number($event)" />
                        </div>
                    </div>
                    <div class="flex items-center justify-between rounded-lg border p-3">
                        <div>
                            <Label for="bf-family">Covers Family</Label>
                            <p class="text-xs text-muted-foreground">Spouse and children can claim under this rule.</p>
                        </div>
                        <input id="bf-family" type="checkbox" v-model="formData.coversFamily" class="size-4 accent-primary" />
                    </div>
                </div>
                <DialogFooter>
                    <Button variant="outline" @click="dialogOpen = false">Cancel</Button>
                    <Button @click="saveRule" :disabled="!formData.benefitType || !formData.jobGrade || formData.annualLimit <= 0">
                        {{ editingRule ? 'Update' : 'Add' }}
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </HRMSLayout>
</template>
