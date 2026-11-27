<script setup lang="ts">
import { UserPlus, Search } from '@lucide/vue';
import HepaLayout from '../../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';

const assigned = [
    { name: 'Nurul Aisyah Binti Hassan', matricNo: '2022101101', programme: 'Computer Science', block: 'Block A', room: 'A-201', semester: 'Sem 5' },
    { name: 'Muhammad Irfan bin Ali', matricNo: '2022101102', programme: 'Business Administration', block: 'Block A', room: 'A-205', semester: 'Sem 5' },
    { name: 'Sarah Lim Wei Ling', matricNo: '2022101103', programme: 'Engineering', block: 'Block B', room: 'B-103', semester: 'Sem 3' },
    { name: 'Aminah binti Rahman', matricNo: '2022101104', programme: 'Islamic Studies', block: 'Block B', room: 'B-112', semester: 'Sem 7' },
    { name: 'Ahmad Zaki bin Yusof', matricNo: '2022101105', programme: 'Computer Science', block: 'Block C', room: 'C-304', semester: 'Sem 5' },
    { name: 'Fatimah Zohra Abdullah', matricNo: '2022101106', programme: 'Arts & Humanities', block: 'Block C', room: 'C-108', semester: 'Sem 3' },
];
</script>

<template>
    <HepaLayout title="Assigned Students" eyebrow="Reporting">
        <div class="mb-4 flex items-center justify-between">
            <div class="relative w-64 sm:w-80">
                <Search class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                <Input class="pl-9 h-9 bg-muted border-none placeholder:text-muted-foreground" placeholder="Search assigned students..." />
            </div>
            <Button size="sm" class="gap-2">
                <UserPlus class="size-4" /> Export List
            </Button>
        </div>

        <AppDataCard title="Room Assignment Records" icon="user-check" variant="section">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Student Name</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Matric No</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Programme</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Block</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Room</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Semester</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="s in assigned" :key="s.matricNo" class="border-b last:border-0 group">
                            <td class="py-3 font-medium">{{ s.name }}</td>
                            <td class="py-3 font-mono text-xs">{{ s.matricNo }}</td>
                            <td class="py-3 text-muted-foreground">{{ s.programme }}</td>
                            <td class="py-3 text-muted-foreground">
                                <Badge variant="secondary" class="text-[10px]">{{ s.block }}</Badge>
                            </td>
                            <td class="py-3 font-mono text-xs">{{ s.room }}</td>
                            <td class="py-3 text-muted-foreground">{{ s.semester }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppDataCard>
    </HepaLayout>
</template>
