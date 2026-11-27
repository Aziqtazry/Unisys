<script setup lang="ts">
import { BookOpen, Search } from '@lucide/vue';
import HepaLayout from '../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Badge } from '@/Shared/Components/ui/badge';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';

const activities = [
    { code: 'ACT001', name: 'Leadership Camp 2024', session: '2024/2025 Sem 1', participants: 120, status: 'Active' as const },
    { code: 'ACT002', name: 'Hackathon Kebangsaan', session: '2024/2025 Sem 1', participants: 85, status: 'Active' as const },
    { code: 'ACT003', name: 'Community Service Outreach', session: '2024/2025 Sem 2', participants: 60, status: 'Active' as const },
    { code: 'ACT004', name: 'Tech Talk: Future of AI', session: '2024/2025 Sem 1', participants: 200, status: 'Completed' as const },
    { code: 'ACT005', name: 'Cultural Night Festival', session: '2023/2024 Sem 2', participants: 350, status: 'Completed' as const },
    { code: 'ACT006', name: 'Sports Carnival 2025', session: '2024/2025 Sem 2', participants: 0, status: 'Planning' as const },
];
</script>

<template>
    <HepaLayout title="Activity" eyebrow="Main">
        <div class="mb-4 flex items-center justify-between">
            <div class="relative w-64 sm:w-80">
                <Search class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                <Input class="pl-9 h-9 bg-muted border-none placeholder:text-muted-foreground" placeholder="Search activities..." />
            </div>
            <Button size="sm" class="gap-2">
                <BookOpen class="size-4" /> Add Activity
            </Button>
        </div>

        <AppDataCard title="Student Activities" icon="book" variant="section">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b">
                        <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Code</th>
                        <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Activity Name</th>
                        <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Session</th>
                        <th class="pb-2 pt-1 text-left font-medium text-muted-foreground text-center">Participants</th>
                        <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="act in activities" :key="act.code" class="border-b last:border-0 group">
                        <td class="py-2.5">
                            <Badge variant="secondary" class="text-[10px] font-mono">{{ act.code }}</Badge>
                        </td>
                        <td class="py-2.5 font-medium">{{ act.name }}</td>
                        <td class="py-2.5 text-muted-foreground">{{ act.session }}</td>
                        <td class="py-2.5 text-center tabular-nums">{{ act.participants }}</td>
                        <td class="py-2.5">
                            <Badge
                                :variant="act.status === 'Active' ? 'default' : act.status === 'Completed' ? 'secondary' : 'outline'"
                                class="text-[10px] px-2"
                            >
                                {{ act.status }}
                            </Badge>
                        </td>
                    </tr>
                </tbody>
            </table>
        </AppDataCard>
    </HepaLayout>
</template>
