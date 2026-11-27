<script setup lang="ts">
import { ref } from 'vue';
import { HeartHandshake, MessageSquare, Search } from '@lucide/vue';
import HepaLayout from '../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Badge } from '@/Shared/Components/ui/badge';
import { Button } from '@/Shared/Components/ui/button';
import { Card, CardContent, CardHeader } from '@/Shared/Components/ui/card';
import { Input } from '@/Shared/Components/ui/input';

const overviewStats = [
    {
        label: 'Total Sessions',
        value: '342',
        icon: MessageSquare,
        tone: 'text-emerald-600',
    },
    {
        label: 'Pending Applications',
        value: '18',
        icon: HeartHandshake,
        tone: 'text-amber-600',
    },
];

const counselingApplications = ref([
    { student: 'Nurul Aisyah Binti Hassan', issueType: 'Academic Stress', counselor: 'Dr. Lim Wei Jie', date: '24 Oct 2026', status: 'Pending' },
    { student: 'Muhammad Irfan bin Ali', issueType: 'Career Guidance', counselor: 'Dr. Raja Amirah', date: '23 Oct 2026', status: 'Approved' },
    { student: 'Sarah Lim Wei Ling', issueType: 'Personality Issue', counselor: 'Dr. Lim Wei Jie', date: '22 Oct 2026', status: 'Approved' },
    { student: 'Aminah binti Rahman', issueType: 'Financial Concern', counselor: 'Dr. Farah Lyana', date: '21 Oct 2026', status: 'Pending' },
    { student: 'Ahmad Zaki bin Yusof', issueType: 'Relationship Issue', counselor: 'Dr. Raja Amirah', date: '20 Oct 2026', status: 'Rejected' },
    { student: 'Fatimah Zohra Abdullah', issueType: 'Academic Stress', counselor: 'Dr. Farah Lyana', date: '19 Oct 2026', status: 'Approved' },
]);
</script>

<template>
    <HepaLayout title="Counseling" eyebrow="Student Affairs">
        <!-- Stat Cards -->
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-2 mb-3 sm:mb-4">
            <Card
                v-for="stat in overviewStats"
                :key="stat.label"
                class="shadow-sm"
            >
                <CardHeader class="flex flex-row items-center justify-between pb-2">
                    <p class="text-sm font-medium text-muted-foreground">{{ stat.label }}</p>
                    <div class="flex items-center justify-center rounded-md bg-muted p-1.5">
                        <component :is="stat.icon" class="size-4 text-muted-foreground" />
                    </div>
                </CardHeader>
                <CardContent>
                    <div class="flex items-baseline gap-2">
                        <p class="text-2xl font-bold tracking-tight">{{ stat.value }}</p>
                    </div>
                </CardContent>
            </Card>
        </div>

        <div class="mb-4 flex items-center justify-between">
            <div class="relative w-64 sm:w-80">
                <Search class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                <Input class="pl-9 h-9 bg-muted border-none placeholder:text-muted-foreground" placeholder="Search applications..." />
            </div>
            <Button size="sm" class="gap-2">
                <HeartHandshake class="size-4" /> New Application
            </Button>
        </div>

        <!-- Applications Table -->
        <AppDataCard title="Counseling Applications" icon="activity" variant="section">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Student</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Issue Type</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Counselor</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Date</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="app in counselingApplications" :key="app.student" class="border-b last:border-0 group">
                            <td class="py-3 font-medium">{{ app.student }}</td>
                            <td class="py-3 text-muted-foreground">{{ app.issueType }}</td>
                            <td class="py-3">{{ app.counselor }}</td>
                            <td class="py-3 text-muted-foreground">{{ app.date }}</td>
                            <td class="py-3">
                                <Badge
                                    v-if="app.status === 'Pending'"
                                    variant="warning"
                                    class="text-[10px] px-2"
                                >
                                    Pending
                                </Badge>
                                <Badge
                                    v-else-if="app.status === 'Approved'"
                                    variant="success"
                                    class="text-[10px] px-2"
                                >
                                    Approved
                                </Badge>
                                <Badge
                                    v-else
                                    variant="destructive"
                                    class="text-[10px] px-2"
                                >
                                    Rejected
                                </Badge>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppDataCard>
    </HepaLayout>
</template>
