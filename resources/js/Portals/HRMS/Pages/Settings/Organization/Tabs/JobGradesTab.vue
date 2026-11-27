<script setup lang="ts">
import { ref, computed } from 'vue';
import { Plus, Pencil, Trash2, Search } from '@lucide/vue';
import AppDataCard from '@/Shared/Components/AppDataCard.vue';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';
import { Label } from '@/Shared/Components/ui/label';
import { Badge } from '@/Shared/Components/ui/badge';
import { Switch } from '@/Shared/Components/ui/switch';
import {
    Table, TableBody, TableCell, TableHead, TableHeader, TableRow,
} from '@/Shared/Components/ui/table';
import {
    Select, SelectContent, SelectItem, SelectTrigger, SelectValue,
} from '@/Shared/Components/ui/select';
import {
    Dialog, DialogContent, DialogDescription, DialogFooter,
    DialogHeader, DialogTitle,
} from '@/Shared/Components/ui/dialog';

type JobGrade = {
    id: number;
    code: string;
    skimType: 'academic' | 'non-academic';
    name: string;
    active: boolean;
};

const jobGrades = ref<JobGrade[]>([
    { id: 1, code: 'DS45', skimType: 'academic', name: 'Academic Senior Grade', active: true },
    { id: 2, code: 'DS41', skimType: 'academic', name: 'Academic Lecturer Grade', active: true },
    { id: 3, code: 'N41', skimType: 'non-academic', name: 'Administrative Officer Grade', active: true },
    { id: 4, code: 'N27', skimType: 'non-academic', name: 'Administrative Assistant Grade', active: true },
    { id: 5, code: 'FA29', skimType: 'non-academic', name: 'Finance Assistant Grade', active: true },
    { id: 6, code: 'J19', skimType: 'non-academic', name: 'Support Staff Grade', active: false },
]);

const skimOptions: { value: JobGrade['skimType']; label: string }[] = [
    { value: 'academic', label: 'Academic' },
    { value: 'non-academic', label: 'Non-Academic' },
];

const searchQuery = ref('');
const skimFilter = ref<'all' | 'academic' | 'non-academic'>('all');

const filteredGrades = computed(() => {
    return jobGrades.value.filter((g) => {
        const matchesSearch = g.code.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            g.name.toLowerCase().includes(searchQuery.value.toLowerCase());
        const matchesSkim = skimFilter.value === 'all' || g.skimType === skimFilter.value;
        return matchesSearch && matchesSkim;
    });
});

const dialogOpen = ref(false);
const editingGrade = ref<JobGrade | null>(null);
const formData = ref<{ code: string; skimType: JobGrade['skimType']; name: string; active: boolean }>({
    code: '', skimType: 'academic', name: '', active: true,
});

function openAddDialog() {
    editingGrade.value = null;
    formData.value = { code: '', skimType: 'academic', name: '', active: true };
    dialogOpen.value = true;
}

function openEditDialog(grade: JobGrade) {
    editingGrade.value = grade;
    formData.value = { code: grade.code, skimType: grade.skimType, name: grade.name, active: grade.active };
    dialogOpen.value = true;
}

function saveGrade() {
    if (editingGrade.value) {
        const idx = jobGrades.value.findIndex(g => g.id === editingGrade.value!.id);
        if (idx !== -1) jobGrades.value[idx] = { ...editingGrade.value, ...formData.value };
    } else {
        const newId = Math.max(0, ...jobGrades.value.map(g => g.id)) + 1;
        jobGrades.value.push({ id: newId, ...formData.value });
    }
    dialogOpen.value = false;
}

function deleteGrade(grade: JobGrade) {
    jobGrades.value = jobGrades.value.filter(g => g.id !== grade.id);
}
</script>

<template>
    <div class="mt-2">
        <div class="flex items-center justify-between gap-3 mb-3">
            <div class="flex-1">
                <div class="flex flex-wrap items-center gap-3 border-b p-4">
                    <div class="relative flex-1 min-w-[200px]">
                        <Search class="absolute left-3 top-1/2 -translate-y-1/2 size-4 text-muted-foreground" />
                        <Input v-model="searchQuery" placeholder="Search by code or name..." class="pl-9" />
                    </div>
                    <Select v-model="skimFilter">
                        <SelectTrigger class="w-full">
                            <SelectValue placeholder="All skim types" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="all">All skim types</SelectItem>
                            <SelectItem value="academic">Academic</SelectItem>
                            <SelectItem value="non-academic">Non-Academic</SelectItem>
                        </SelectContent>
                    </Select>
                </div>
            </div>
            <Button @click="openAddDialog">
                <Plus class="size-4" />
                Add Job Grade
            </Button>
        </div>

        <AppDataCard title="Job Grade Records" icon="briefcase" variant="section">
            <template #actions>
                <Badge variant="muted">{{ filteredGrades.length }} of {{ jobGrades.length }}</Badge>
            </template>

            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Code</TableHead>
                        <TableHead>Grade Name</TableHead>
                        <TableHead>Skim Type</TableHead>
                        <TableHead>Status</TableHead>
                        <TableHead class="text-right">Actions</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="grade in filteredGrades" :key="grade.id">
                        <TableCell class="font-mono font-semibold">{{ grade.code }}</TableCell>
                        <TableCell class="font-semibold">{{ grade.name }}</TableCell>
                        <TableCell>
                            <Badge variant="muted">{{ grade.skimType === 'academic' ? 'Academic' : 'Non-Academic' }}</Badge>
                        </TableCell>
                        <TableCell>
                            <Badge :variant="grade.active ? 'default' : 'secondary'">
                                {{ grade.active ? 'Active' : 'Inactive' }}
                            </Badge>
                        </TableCell>
                        <TableCell class="text-right">
                            <div class="flex justify-end gap-1">
                                <Button variant="ghost" size="icon-sm" @click="openEditDialog(grade)">
                                    <Pencil class="size-4" />
                                </Button>
                                <Button variant="ghost" size="icon-sm" @click="deleteGrade(grade)">
                                    <Trash2 class="size-4 text-destructive" />
                                </Button>
                            </div>
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="filteredGrades.length === 0">
                        <TableCell colspan="5" class="text-center text-muted-foreground py-8">
                            No job grades found.
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </AppDataCard>

        <Dialog v-model:open="dialogOpen">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>{{ editingGrade ? 'Edit Job Grade' : 'Add Job Grade' }}</DialogTitle>
                    <DialogDescription>Job grades determine leave entitlements, medical limits, and approval routing.</DialogDescription>
                </DialogHeader>
                <div class="space-y-4 py-2">
                    <div class="space-y-2">
                        <Label for="jg-code">Code</Label>
                        <Input id="jg-code" v-model="formData.code" placeholder="e.g. DS45" />
                    </div>
                    <div class="space-y-2">
                        <Label for="jg-name">Grade Name</Label>
                        <Input id="jg-name" v-model="formData.name" placeholder="e.g. Academic Senior Grade" />
                    </div>
                    <div class="space-y-2">
                        <Label>Skim Type</Label>
                        <Select v-model="formData.skimType">
                            <SelectTrigger class="w-full">
                                <SelectValue placeholder="Select skim type" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem v-for="opt in skimOptions" :key="opt.value" :value="opt.value">
                                    {{ opt.label }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                    </div>
                    <div class="flex items-center justify-between rounded-lg border p-3">
                        <div>
                            <Label for="jg-active">Active</Label>
                            <p class="text-xs text-muted-foreground">Inactive grades can't be assigned to new employees.</p>
                        </div>
                        <Switch id="jg-active" :model-value="formData.active" @update:model-value="formData.active = $event" />
                    </div>
                </div>
                <DialogFooter>
                    <Button variant="outline" @click="dialogOpen = false">Cancel</Button>
                    <Button @click="saveGrade">{{ editingGrade ? 'Update' : 'Add' }}</Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </div>
</template>
