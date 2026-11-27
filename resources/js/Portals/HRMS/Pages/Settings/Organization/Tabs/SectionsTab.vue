<script setup lang="ts">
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

type Section = {
    id: number;
    code: string;
    name: string;
    staffCount: number;
};

const sections = ref<Section[]>([
    { id: 1, code: 'ACAD', name: 'Academic Affairs', staffCount: 42 },
    { id: 2, code: 'FIN', name: 'Finance & Bursary', staffCount: 18 },
    { id: 3, code: 'REG', name: 'Registrar', staffCount: 24 },
    { id: 4, code: 'ICT', name: 'Information Technology', staffCount: 15 },
    { id: 5, code: 'LIB', name: 'Library Services', staffCount: 11 },
    { id: 6, code: 'FAC', name: 'Facilities Management', staffCount: 28 },
    { id: 7, code: 'STU', name: 'Student Affairs (HEPA)', staffCount: 16 },
]);

const searchQuery = ref('');

const filteredSections = computed(() => {
    return sections.value.filter((s) =>
        s.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
        s.code.toLowerCase().includes(searchQuery.value.toLowerCase()),
    );
});

const dialogOpen = ref(false);
const editingSection = ref<Section | null>(null);
const formData = ref({ code: '', name: '' });

function openAddDialog() {
    editingSection.value = null;
    formData.value = { code: '', name: '' };
    dialogOpen.value = true;
}

function openEditDialog(section: Section) {
    editingSection.value = section;
    formData.value = { code: section.code, name: section.name };
    dialogOpen.value = true;
}

function saveSection() {
    if (editingSection.value) {
        const idx = sections.value.findIndex(s => s.id === editingSection.value!.id);
        if (idx !== -1) sections.value[idx] = { ...sections.value[idx], ...formData.value };
    } else {
        const newId = Math.max(0, ...sections.value.map(s => s.id)) + 1;
        sections.value.push({ id: newId, staffCount: 0, ...formData.value });
    }
    dialogOpen.value = false;
}

function deleteSection(section: Section) {
    sections.value = sections.value.filter(s => s.id !== section.id);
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
                Add Section
            </Button>
        </div>

        <AppDataCard title="Section Records" icon="layout" variant="section">
            <template #actions>
                <Badge variant="muted">{{ filteredSections.length }} of {{ sections.length }}</Badge>
            </template>

            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Code</TableHead>
                        <TableHead>Section Name</TableHead>
                        <TableHead>Staff Assigned</TableHead>
                        <TableHead class="text-right">Actions</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="section in filteredSections" :key="section.id">
                        <TableCell class="font-mono font-semibold">{{ section.code }}</TableCell>
                        <TableCell class="font-semibold">{{ section.name }}</TableCell>
                        <TableCell class="text-muted-foreground">{{ section.staffCount }}</TableCell>
                        <TableCell class="text-right">
                            <div class="flex justify-end gap-1">
                                <Button variant="ghost" size="icon-sm" title="Edit section" @click="openEditDialog(section)">
                                    <Pencil class="size-4" />
                                </Button>
                                <Button variant="ghost" size="icon-sm" title="Delete section" @click="deleteSection(section)">
                                    <Trash2 class="size-4 text-destructive" />
                                </Button>
                            </div>
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="filteredSections.length === 0">
                        <TableCell colspan="4" class="text-center text-muted-foreground py-8">
                            No sections found.
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </AppDataCard>

        <Dialog v-model:open="dialogOpen">
            <DialogContent class="max-w-md">
                <DialogHeader>
                    <DialogTitle>{{ editingSection ? 'Edit Section' : 'Add Section' }}</DialogTitle>
                    <DialogDescription>Sections group staff for approval routing and report filtering.</DialogDescription>
                </DialogHeader>
                <div class="space-y-4 py-2">
                    <div class="space-y-2">
                        <Label for="sec-code">Code</Label>
                        <Input id="sec-code" v-model="formData.code" placeholder="e.g. ACAD" />
                    </div>
                    <div class="space-y-2">
                        <Label for="sec-name">Section Name</Label>
                        <Input id="sec-name" v-model="formData.name" placeholder="e.g. Academic Affairs" />
                    </div>
                </div>
                <DialogFooter>
                    <Button variant="outline" @click="dialogOpen = false">Cancel</Button>
                    <Button @click="saveSection" :disabled="!formData.name || !formData.code">
                        {{ editingSection ? 'Update' : 'Add' }}
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </div>
</template>
