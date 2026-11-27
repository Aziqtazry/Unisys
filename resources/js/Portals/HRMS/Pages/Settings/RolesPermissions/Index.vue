<script setup lang="ts">
import HRMSLayout from '../../../Layouts/HRMSLayout.vue';
import { ref, computed } from 'vue';
import { Plus, Pencil, Trash2, Search, ShieldCheck } from '@lucide/vue';
import AppDataCard from '@/Shared/Components/AppDataCard.vue';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';
import { Badge } from '@/Shared/Components/ui/badge';
import { Switch } from '@/Shared/Components/ui/switch';
import { Label } from '@/Shared/Components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/Shared/Components/ui/select';
import {
    Table, TableBody, TableCell, TableHead, TableHeader, TableRow,
} from '@/Shared/Components/ui/table';
import {
    Dialog, DialogContent, DialogDescription, DialogFooter,
    DialogHeader, DialogTitle,
} from '@/Shared/Components/ui/dialog';

type Role = {
    id: number;
    name: string;
    description: string;
    userCount: number;
    active: boolean;
};

const roles = ref<Role[]>([
    { id: 1, name: 'Admin', description: 'Full system access with all permissions.', userCount: 3, active: true },
    { id: 2, name: 'HR Officer', description: 'Manage employees, leaves, claims, and reports.', userCount: 6, active: true },
    { id: 3, name: 'Supervisor', description: 'Team approvals and attendance monitoring.', userCount: 34, active: true },
    { id: 4, name: 'Employee', description: 'Self-service dashboard with personal records.', userCount: 248, active: true },
    { id: 5, name: 'HEPA Officer', description: 'Handle HEPA-related approvals and documentation.', userCount: 4, active: true },
    { id: 6, name: 'Finance Officer', description: 'Payroll processing and financial reports.', userCount: 5, active: false },
]);

const searchQuery = ref('');
const statusFilter = ref<'all' | 'active' | 'inactive'>('all');

const filteredRoles = computed(() => {
    return roles.value.filter((r) => {
        const matchesSearch = r.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            r.description.toLowerCase().includes(searchQuery.value.toLowerCase());
        const matchesStatus = statusFilter.value === 'all' ||
            (statusFilter.value === 'active' && r.active) ||
            (statusFilter.value === 'inactive' && !r.active);
        return matchesSearch && matchesStatus;
    });
});

const dialogOpen = ref(false);
const editingRole = ref<Role | null>(null);
const formData = ref<{ name: string; description: string; active: boolean }>({
    name: '', description: '', active: true,
});

function openAddDialog() {
    editingRole.value = null;
    formData.value = { name: '', description: '', active: true };
    dialogOpen.value = true;
}

function openEditDialog(role: Role) {
    editingRole.value = role;
    formData.value = { name: role.name, description: role.description, active: role.active };
    dialogOpen.value = true;
}

function saveRole() {
    if (!formData.value.name.trim()) return;
    if (editingRole.value) {
        const idx = roles.value.findIndex(r => r.id === editingRole.value!.id);
        if (idx !== -1) roles.value[idx] = { ...editingRole.value, ...formData.value };
    } else {
        const newId = Math.max(0, ...roles.value.map(r => r.id)) + 1;
        roles.value.push({ id: newId, ...formData.value, userCount: 0 });
    }
    dialogOpen.value = false;
}

function deleteRole(role: Role) {
    roles.value = roles.value.filter(r => r.id !== role.id);
}
</script>

<template>
    <HRMSLayout title="Roles & Permissions">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Roles & Permissions</h1>
                <p class="mt-1 text-sm text-muted-foreground">Manage roles and their access scopes within the HRMS portal.</p>
            </div>
            <Button @click="openAddDialog">
                <Plus class="size-4" />
                Add Role
            </Button>
        </div>

        <AppDataCard title="Role Records" icon="briefcase" variant="section" class="mt-6">
            <template #actions>
                <Badge variant="muted">{{ filteredRoles.length }} of {{ roles.length }}</Badge>
            </template>

            <div class="flex flex-wrap items-center gap-3 border-b p-4">
                <div class="relative flex-1 min-w-[200px]">
                    <Search class="absolute left-3 top-1/2 -translate-y-1/2 size-4 text-muted-foreground" />
                    <Input v-model="searchQuery" placeholder="Search by role name or description..." class="pl-9" />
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

            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Role Name</TableHead>
                        <TableHead>Description</TableHead>
                        <TableHead>Users</TableHead>
                        <TableHead>Status</TableHead>
                        <TableHead class="text-right">Actions</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="role in filteredRoles" :key="role.id">
                        <TableCell class="font-semibold">{{ role.name }}</TableCell>
                        <TableCell class="text-muted-foreground">{{ role.description }}</TableCell>
                        <TableCell>{{ role.userCount }}</TableCell>
                        <TableCell>
                            <Badge :variant="role.active ? 'default' : 'secondary'">
                                {{ role.active ? 'Active' : 'Inactive' }}
                            </Badge>
                        </TableCell>
                        <TableCell class="text-right">
                            <div class="flex justify-end gap-1">
                                <Button variant="ghost" size="icon-sm" @click="openEditDialog(role)" title="Edit role">
                                    <Pencil class="size-4" />
                                </Button>
                                <Button variant="ghost" size="icon-sm" @click="deleteRole(role)" title="Delete role">
                                    <Trash2 class="size-4 text-destructive" />
                                </Button>
                            </div>
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="filteredRoles.length === 0">
                        <TableCell colspan="5" class="text-center text-muted-foreground py-8">
                            No roles found.
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </AppDataCard>

        <Dialog v-model:open="dialogOpen">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>{{ editingRole ? 'Edit Role' : 'Add Role' }}</DialogTitle>
                    <DialogDescription>
                        {{ editingRole ? 'Update the role name, description, and active state.' : 'Create a new role to define access permissions.' }}
                    </DialogDescription>
                </DialogHeader>
                <div class="space-y-4 py-2">
                    <div class="space-y-2">
                        <Label for="role-name">Role Name</Label>
                        <Input id="role-name" v-model="formData.name" placeholder="e.g. HR Officer" />
                    </div>
                    <div class="space-y-2">
                        <Label for="role-desc">Description</Label>
                        <Input id="role-desc" v-model="formData.description" placeholder="e.g. Manage employees, leaves, and claims." />
                    </div>
                    <div class="flex items-center justify-between rounded-lg border p-3">
                        <div>
                            <Label for="role-active">Active</Label>
                            <p class="text-xs text-muted-foreground">Inactive roles can't be assigned to users.</p>
                        </div>
                        <Switch id="role-active" :model-value="formData.active" @update:model-value="formData.active = $event" />
                    </div>
                </div>
                <DialogFooter>
                    <Button variant="outline" @click="dialogOpen = false">Cancel</Button>
                    <Button @click="saveRole">{{ editingRole ? 'Update' : 'Add' }}</Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </HRMSLayout>
</template>
