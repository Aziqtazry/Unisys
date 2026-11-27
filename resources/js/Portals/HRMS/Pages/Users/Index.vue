<script setup lang="ts">
import HRMSLayout from '../../Layouts/HRMSLayout.vue';
import { ref, computed } from 'vue';
import { Plus, Pencil, Trash2, Search, ShieldCheck, KeyRound } from '@lucide/vue';
import AppDataCard from '@/Shared/Components/AppDataCard.vue';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';
import { Badge } from '@/Shared/Components/ui/badge';
import { Label } from '@/Shared/Components/ui/label';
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

type UserAccount = {
    id: number;
    name: string;
    email: string;
    role: string;
    active: boolean;
    lastLogin: string;
};

const roleOptions = ['Admin', 'HR Officer', 'Supervisor', 'Employee', 'HEPA Officer', 'Finance Officer'];

const users = ref<UserAccount[]>([
    { id: 1, name: 'System Admin', email: 'admin@vms.edu.my', role: 'Admin', active: true, lastLogin: '10 Jul 2026, 09:22' },
    { id: 2, name: 'Hana Abdullah', email: 'hana@vms.edu.my', role: 'HR Officer', active: true, lastLogin: '10 Jul 2026, 08:15' },
    { id: 3, name: 'Aiman Hakim', email: 'aiman@vms.edu.my', role: 'Supervisor', active: true, lastLogin: '09 Jul 2026, 17:40' },
    { id: 4, name: 'Nur Aisyah binti Hassan', email: 'aisyah@vms.edu.my', role: 'Employee', active: true, lastLogin: '10 Jul 2026, 09:01' },
    { id: 5, name: 'Dr. Amir Zain bin Omar', email: 'amir@vms.edu.my', role: 'Supervisor', active: true, lastLogin: '08 Jul 2026, 14:30' },
    { id: 6, name: 'Ravi a/l Kumar', email: 'ravi@vms.edu.my', role: 'Employee', active: true, lastLogin: '10 Jul 2026, 08:45' },
    { id: 7, name: 'Melissa Wong Li Mei', email: 'melissa@vms.edu.my', role: 'Employee', active: true, lastLogin: '09 Jul 2026, 16:20' },
    { id: 8, name: 'Siti Mariam binti Ismail', email: 'mariam@vms.edu.my', role: 'Employee', active: false, lastLogin: '15 Jun 2026, 11:10' },
    { id: 9, name: 'Daniel bin Tan', email: 'daniel@vms.edu.my', role: 'Employee', active: true, lastLogin: '10 Jul 2026, 07:55' },
    { id: 10, name: 'Chan Mei Ling', email: 'meiling@vms.edu.my', role: 'Employee', active: true, lastLogin: '09 Jul 2026, 13:00' },
]);

const searchQuery = ref('');
const roleFilter = ref<string>('all');

const filteredUsers = computed(() => {
    return users.value.filter((u) => {
        const matchesSearch = u.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            u.email.toLowerCase().includes(searchQuery.value.toLowerCase());
        const matchesRole = roleFilter.value === 'all' || u.role === roleFilter.value;
        return matchesSearch && matchesRole;
    });
});

const dialogOpen = ref(false);
const editingUser = ref<UserAccount | null>(null);
const formData = ref<{ name: string; email: string; role: string; active: boolean }>({
    name: '', email: '', role: 'Employee', active: true,
});

function openAddDialog() {
    editingUser.value = null;
    formData.value = { name: '', email: '', role: 'Employee', active: true };
    dialogOpen.value = true;
}

function openEditDialog(user: UserAccount) {
    editingUser.value = user;
    formData.value = { name: user.name, email: user.email, role: user.role, active: user.active };
    dialogOpen.value = true;
}

function saveUser() {
    if (!formData.value.name.trim() || !formData.value.email.trim()) return;
    if (editingUser.value) {
        const idx = users.value.findIndex(u => u.id === editingUser.value!.id);
        if (idx !== -1) users.value[idx] = { ...editingUser.value, ...formData.value };
    } else {
        const newId = Math.max(0, ...users.value.map(u => u.id)) + 1;
        users.value.push({ id: newId, ...formData.value, lastLogin: 'Never' });
    }
    dialogOpen.value = false;
}

function deleteUser(user: UserAccount) {
    users.value = users.value.filter(u => u.id !== user.id);
}

function roleVariant(role: string): 'default' | 'secondary' | 'outline' | 'destructive' {
    switch (role) {
        case 'Admin': return 'destructive';
        case 'HR Officer': return 'default';
        case 'Supervisor': return 'outline';
        default: return 'secondary';
    }
}
</script>

<template>
    <HRMSLayout title="User Accounts">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">User Accounts</h1>
                <p class="mt-1 text-sm text-muted-foreground">Manage system users and their assigned roles. Admin only.</p>
            </div>
            <Button @click="openAddDialog">
                <Plus class="size-4" />
                Add User
            </Button>
        </div>

        <AppDataCard title="User Records" icon="user" variant="section" class="mt-6">
            <template #actions>
                <Badge variant="muted">{{ filteredUsers.length }} of {{ users.length }}</Badge>
            </template>

            <div class="flex flex-wrap items-center gap-3 border-b p-4">
                <div class="relative flex-1 min-w-[200px]">
                    <Search class="absolute left-3 top-1/2 -translate-y-1/2 size-4 text-muted-foreground" />
                    <Input v-model="searchQuery" placeholder="Search name or email..." class="pl-9" />
                </div>
                <Select v-model="roleFilter">
                    <SelectTrigger class="w-[180px]">
                        <SelectValue placeholder="All roles" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all">All roles</SelectItem>
                        <SelectItem v-for="role in roleOptions" :key="role" :value="role">{{ role }}</SelectItem>
                    </SelectContent>
                </Select>
            </div>

            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Name</TableHead>
                        <TableHead>Email</TableHead>
                        <TableHead>Role</TableHead>
                        <TableHead>Last Login</TableHead>
                        <TableHead>Status</TableHead>
                        <TableHead class="text-right">Actions</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="user in filteredUsers" :key="user.id">
                        <TableCell class="font-semibold">{{ user.name }}</TableCell>
                        <TableCell class="text-muted-foreground">{{ user.email }}</TableCell>
                        <TableCell>
                            <Badge :variant="roleVariant(user.role)">
                                {{ user.role }}
                            </Badge>
                        </TableCell>
                        <TableCell class="text-sm text-muted-foreground">{{ user.lastLogin }}</TableCell>
                        <TableCell>
                            <Badge :variant="user.active ? 'default' : 'secondary'">
                                {{ user.active ? 'Active' : 'Inactive' }}
                            </Badge>
                        </TableCell>
                        <TableCell class="text-right">
                            <div class="flex justify-end gap-1">
                                <Button variant="ghost" size="icon-sm" title="Edit user" @click="openEditDialog(user)">
                                    <Pencil class="size-4" />
                                </Button>
                                <Button variant="ghost" size="icon-sm" title="Delete user" @click="deleteUser(user)">
                                    <Trash2 class="size-4 text-destructive" />
                                </Button>
                            </div>
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="filteredUsers.length === 0">
                        <TableCell colspan="6" class="text-center text-muted-foreground py-8">
                            No users found.
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </AppDataCard>

        <Dialog v-model:open="dialogOpen">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>{{ editingUser ? 'Edit User' : 'Add User' }}</DialogTitle>
                    <DialogDescription>
                        {{ editingUser ? 'Update user details and assigned role.' : 'Create a new system user account and assign a role.' }}
                    </DialogDescription>
                </DialogHeader>
                <div class="space-y-4 py-2">
                    <div class="space-y-2">
                        <Label for="user-name">Full Name</Label>
                        <Input id="user-name" v-model="formData.name" placeholder="e.g. Hana Abdullah" />
                    </div>
                    <div class="space-y-2">
                        <Label for="user-email">Email</Label>
                        <Input id="user-email" v-model="formData.email" placeholder="e.g. hana@vms.edu.my" />
                    </div>
                    <div class="space-y-2">
                        <Label>Assigned Role</Label>
                        <Select v-model="formData.role">
                            <SelectTrigger class="w-full">
                                <SelectValue placeholder="Select role" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem v-for="role in roleOptions" :key="role" :value="role">{{ role }}</SelectItem>
                            </SelectContent>
                        </Select>
                        <p class="text-xs text-muted-foreground">The role determines what pages and actions this user can access.</p>
                    </div>
                    <div class="flex items-center justify-between rounded-lg border p-3">
                        <div>
                            <Label for="user-active">Active</Label>
                            <p class="text-xs text-muted-foreground">Inactive users cannot log in.</p>
                        </div>
                        <Switch id="user-active" :model-value="formData.active" @update:model-value="formData.active = $event" />
                    </div>
                </div>
                <DialogFooter>
                    <Button variant="outline" @click="dialogOpen = false">Cancel</Button>
                    <Button @click="saveUser">{{ editingUser ? 'Update' : 'Add' }}</Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </HRMSLayout>
</template>
