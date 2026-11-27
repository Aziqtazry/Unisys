<script setup lang="ts">
import { Shield, Search } from '@lucide/vue';
import HepaLayout from '../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Badge } from '@/Shared/Components/ui/badge';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';

const wardens = [
    { name: 'Encik Rosli bin Hassan', block: 'Block A', contact: 'rosli.hassan@university.edu.my', shift: 'Morning (7AM - 12PM)', status: 'Active' },
    { name: 'Puan Zarina binti Omar', block: 'Block B', contact: 'zarina.omar@university.edu.my', shift: 'Morning (7AM - 12PM)', status: 'Active' },
    { name: 'Encik Azman bin Ismail', block: 'Block C', contact: 'azman.ismail@university.edu.my', shift: 'Afternoon (12PM - 6PM)', status: 'Active' },
    { name: 'Puan Nurul Huda binti Yaacob', block: 'Block D', contact: 'nurul.huda@university.edu.my', shift: 'Afternoon (12PM - 6PM)', status: 'Off Duty' },
    { name: 'Dr. Khairul Anwar bin Ali', block: 'Block E', contact: 'khairul.anwar@university.edu.my', shift: 'Night (6PM - 10PM)', status: 'Active' },
];
</script>

<template>
    <HepaLayout title="Warden" eyebrow="Residential">
        <div class="mb-4 flex items-center justify-between">
            <div class="relative w-64 sm:w-80">
                <Search class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                <Input class="pl-9 h-9 bg-muted border-none placeholder:text-muted-foreground" placeholder="Search wardens..." />
            </div>
            <Button size="sm" class="gap-2">
                <Shield class="size-4" /> Add Warden
            </Button>
        </div>

        <AppDataCard title="Warden Assignments" icon="user" variant="section">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Name</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Block</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Contact</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Shift</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="w in wardens" :key="w.name" class="border-b last:border-0 group">
                            <td class="py-3 font-medium">{{ w.name }}</td>
                            <td class="py-3">
                                <Badge variant="secondary" class="text-[10px]">{{ w.block }}</Badge>
                            </td>
                            <td class="py-3 text-muted-foreground">
                                <span class="group-hover:text-foreground transition-colors">{{ w.contact }}</span>
                            </td>
                            <td class="py-3 text-muted-foreground">{{ w.shift }}</td>
                            <td class="py-3">
                                <Badge :variant="w.status === 'Active' ? 'success' : 'muted'" class="text-[10px] px-2">
                                    {{ w.status }}
                                </Badge>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppDataCard>
    </HepaLayout>
</template>
