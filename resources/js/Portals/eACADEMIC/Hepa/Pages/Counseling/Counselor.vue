<script setup lang="ts">
import { UserCheck, Search } from '@lucide/vue';
import HepaLayout from '../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Badge } from '@/Shared/Components/ui/badge';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';

const counselors = [
    { name: 'Dr. Lim Wei Jie', specialization: 'Academic Stress & Anxiety', contact: 'lim.weijie@university.edu.my', status: 'Available' },
    { name: 'Dr. Raja Amirah binti Hassan', specialization: 'Career Development', contact: 'raja.amirah@university.edu.my', status: 'Available' },
    { name: 'Dr. Farah Lyana binti Ibrahim', specialization: 'Interpersonal Relationships', contact: 'farah.lyana@university.edu.my', status: 'On Leave' },
    { name: 'Dr. Tan Kok Wei', specialization: 'Financial Counseling', contact: 'tan.kokwei@university.edu.my', status: 'Available' },
    { name: 'Dr. Noorashikin binti Abdul', specialization: 'Personality Development', contact: 'noorashikin@university.edu.my', status: 'Available' },
];

const statusVariant = (s: string) => s === 'Available' ? 'success' : 'muted';
</script>

<template>
    <HepaLayout title="Counselors" eyebrow="Student Affairs">
        <div class="mb-4 flex items-center justify-between">
            <div class="relative w-64 sm:w-80">
                <Search class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                <Input class="pl-9 h-9 bg-muted border-none placeholder:text-muted-foreground" placeholder="Search counselors..." />
            </div>
            <Button size="sm" class="gap-2">
                <UserCheck class="size-4" /> Add Counselor
            </Button>
        </div>

        <AppDataCard title="Counselor Directory" icon="users" variant="section">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Name</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Specialization</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Contact</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="c in counselors" :key="c.name" class="border-b last:border-0 group">
                            <td class="py-3 font-medium">{{ c.name }}</td>
                            <td class="py-3 text-muted-foreground">{{ c.specialization }}</td>
                            <td class="py-3 text-muted-foreground">
                                <span class="group-hover:text-foreground transition-colors">{{ c.contact }}</span>
                            </td>
                            <td class="py-3">
                                <Badge :variant="statusVariant(c.status)" class="text-[10px] px-2">
                                    {{ c.status }}
                                </Badge>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppDataCard>
    </HepaLayout>
</template>
