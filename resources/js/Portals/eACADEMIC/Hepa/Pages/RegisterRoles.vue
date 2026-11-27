<script setup lang="ts">
import { UserPlus, Search } from '@lucide/vue';
import HepaLayout from '../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Badge } from '@/Shared/Components/ui/badge';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';

const staffRoles = [
    { name: 'Dr. Siti Aminah', role: 'Director', email: 'siti.aminah@university.edu.my', status: 'Active' },
    { name: 'Ir. Mohd Razif', role: 'Deputy Director', email: 'mohd.razif@university.edu.my', status: 'Active' },
    { name: 'Noor Hidayah', role: 'Hostel Manager', email: 'noor.hidayah@university.edu.my', status: 'Active' },
    { name: 'Dr. Lim Wei Jie', role: 'Counseling Head', email: 'lim.weijie@university.edu.my', status: 'Inactive' },
    { name: 'Fatimah Zahra', role: 'Discipline Officer', email: 'fatimah.zahra@university.edu.my', status: 'Active' },
    { name: 'Ahmad Tarmizi', role: 'Warden', email: 'ahmad.tarmizi@university.edu.my', status: 'Inactive' },
];
</script>

<template>
    <HepaLayout title="Register Roles" eyebrow="Staff Management">
        <div class="mb-4 flex items-center justify-between">
            <div class="relative w-64 sm:w-80">
                <Search class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                <Input class="pl-9 h-9 bg-muted border-none placeholder:text-muted-foreground" placeholder="Search roles..." />
            </div>
            <Button size="sm" class="gap-2">
                <UserPlus class="size-4" /> Add New Role
            </Button>
        </div>

        <AppDataCard title="HEPA Staff Roles" icon="users" variant="section">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Name</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Role</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Email</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="role in staffRoles" :key="role.name" class="border-b last:border-0 group">
                            <td class="py-3 font-medium">{{ role.name }}</td>
                            <td class="py-3 text-muted-foreground">{{ role.role }}</td>
                            <td class="py-3 text-muted-foreground">
                                <span class="group-hover:text-foreground transition-colors">{{ role.email }}</span>
                            </td>
                            <td class="py-3">
                                <Badge :variant="role.status === 'Active' ? 'success' : 'muted'" class="text-[10px] px-2">
                                    {{ role.status }}
                                </Badge>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppDataCard>
    </HepaLayout>
</template>
