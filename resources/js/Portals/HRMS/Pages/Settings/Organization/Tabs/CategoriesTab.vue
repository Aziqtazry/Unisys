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

type Category = {
    id: number;
    code: string;
    name: string;
    description: string;
    active: boolean;
};

const categories = ref<Category[]>([
    { id: 1, code: 'PERM', name: 'Permanent', description: 'Full-time permanent staff', active: true },
    { id: 2, code: 'CTR', name: 'Contract', description: 'Fixed-term employment', active: true },
    { id: 3, code: 'PT', name: 'Part-time', description: 'Reduced working hours', active: true },
    { id: 4, code: 'INT', name: 'Intern', description: 'Internship / trainee', active: false },
    { id: 5, code: 'VIS', name: 'Visiting', description: 'Visiting lecturer or consultant', active: true },
]);

const searchQuery = ref('');
const statusFilter = ref<'all' | 'active' | 'inactive'>('all');

const filteredCategories = computed(() => {
    return categories.value.filter((c) => {
        const matchesSearch = c.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            c.code.toLowerCase().includes(searchQuery.value.toLowerCase());
        const matchesStatus = statusFilter.value === 'all' ||
            (statusFilter.value === 'active' && c.active) ||
            (statusFilter.value === 'inactive' && !c.active);
        return matchesSearch && matchesStatus;
    });
});

const dialogOpen = ref(false);
const editingCategory = ref<Category | null>(null);
const formData = ref({ code: '', name: '', description: '', active: true });

function openAddDialog() {
    editingCategory.value = null;
    formData.value = { code: '', name: '', description: '', active: true };
    dialogOpen.value = true;
}

function openEditDialog(category: Category) {
    editingCategory.value = category;
    formData.value = { ...category };
    dialogOpen.value = true;
}

function saveCategory() {
    if (editingCategory.value) {
        const idx = categories.value.findIndex(c => c.id === editingCategory.value!.id);
        if (idx !== -1) {
            categories.value[idx] = { ...editingCategory.value, ...formData.value };
        }
    } else {
        const newId = Math.max(0, ...categories.value.map(c => c.id)) + 1;
        categories.value.push({ id: newId, ...formData.value });
    }
    dialogOpen.value = false;
}

function deleteCategory(category: Category) {
    categories.value = categories.value.filter(c => c.id !== category.id);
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
                Add Category
            </Button>
        </div>

        <AppDataCard title="Category Records" icon="briefcase" variant="section">
            <template #actions>
                <Badge variant="muted">{{ filteredCategories.length }} of {{ categories.length }}</Badge>
            </template>

            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Code</TableHead>
                        <TableHead>Name</TableHead>
                        <TableHead>Description</TableHead>
                        <TableHead>Status</TableHead>
                        <TableHead class="text-right">Actions</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="category in filteredCategories" :key="category.id">
                        <TableCell class="font-mono font-semibold">{{ category.code }}</TableCell>
                        <TableCell class="font-semibold">{{ category.name }}</TableCell>
                        <TableCell class="text-muted-foreground">{{ category.description }}</TableCell>
                        <TableCell>
                            <Badge :variant="category.active ? 'default' : 'secondary'">
                                {{ category.active ? 'Active' : 'Inactive' }}
                            </Badge>
                        </TableCell>
                        <TableCell class="text-right">
                            <div class="flex justify-end gap-1">
                                <Button variant="ghost" size="icon-sm" @click="openEditDialog(category)">
                                    <Pencil class="size-4" />
                                </Button>
                                <Button variant="ghost" size="icon-sm" @click="deleteCategory(category)">
                                    <Trash2 class="size-4 text-destructive" />
                                </Button>
                            </div>
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="filteredCategories.length === 0">
                        <TableCell colspan="5" class="text-center text-muted-foreground py-8">
                            No categories found.
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </AppDataCard>

        <Dialog v-model:open="dialogOpen">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>{{ editingCategory ? 'Edit Category' : 'Add Category' }}</DialogTitle>
                    <DialogDescription>Staff categories classify employment type for entitlement and reporting.</DialogDescription>
                </DialogHeader>
                <div class="space-y-4 py-2">
                    <div class="space-y-2">
                        <Label for="cat-code">Code</Label>
                        <Input id="cat-code" v-model="formData.code" placeholder="e.g. PERM" />
                    </div>
                    <div class="space-y-2">
                        <Label for="cat-name">Name</Label>
                        <Input id="cat-name" v-model="formData.name" placeholder="e.g. Permanent" />
                    </div>
                    <div class="space-y-2">
                        <Label for="cat-desc">Description</Label>
                        <Input id="cat-desc" v-model="formData.description" placeholder="Brief description" />
                    </div>
                    <div class="flex items-center justify-between rounded-lg border p-3">
                        <div>
                            <Label for="cat-active">Active</Label>
                            <p class="text-xs text-muted-foreground">Inactive categories can't be assigned to new employees.</p>
                        </div>
                        <Switch id="cat-active" :model-value="formData.active" @update:model-value="formData.active = $event" />
                    </div>
                </div>
                <DialogFooter>
                    <Button variant="outline" @click="dialogOpen = false">Cancel</Button>
                    <Button @click="saveCategory">{{ editingCategory ? 'Update' : 'Add' }}</Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </div>
</template>
