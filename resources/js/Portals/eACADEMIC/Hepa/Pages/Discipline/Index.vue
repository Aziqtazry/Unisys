<script setup lang="ts">
import { ref } from 'vue';
import { Scale, AlertCircle, CheckCircle2, Search } from '@lucide/vue';
import HepaLayout from '../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Badge } from '@/Shared/Components/ui/badge';
import { Button } from '@/Shared/Components/ui/button';
import { Card, CardContent, CardHeader } from '@/Shared/Components/ui/card';
import { Input } from '@/Shared/Components/ui/input';

const overviewStats = [
    {
        label: 'Total Cases',
        value: '156',
        icon: Scale,
        tone: 'text-blue-600',
    },
    {
        label: 'Pending Review',
        value: '23',
        icon: AlertCircle,
        tone: 'text-amber-600',
    },
    {
        label: 'Resolved',
        value: '133',
        icon: CheckCircle2,
        tone: 'text-emerald-600',
    },
];

const disciplineCases = ref([
    { caseId: 'DCM-2024-089', student: 'Nurul Aisyah Binti Hassan', type: 'Late for Class', date: '24 Oct 2026', status: 'Pending' },
    { caseId: 'DCM-2024-088', student: 'Muhammad Irfan bin Ali', type: 'Dress Code Violation', date: '23 Oct 2026', status: 'Resolved' },
    { caseId: 'DCM-2024-087', student: 'Sarah Lim Wei Ling', type: 'Plagiarism', date: '22 Oct 2026', status: 'Pending' },
    { caseId: 'DCM-2024-086', student: 'Aminah binti Rahman', type: 'Disturbance in Hostel', date: '21 Oct 2026', status: 'Resolved' },
    { caseId: 'DCM-2024-085', student: 'Ahmad Zaki bin Yusof', type: 'Misconduct during Exam', date: '20 Oct 2026', status: 'Pending' },
    { caseId: 'DCM-2024-084', student: 'Fatimah Zohra Abdullah', type: 'Unauthorized Gathering', date: '19 Oct 2026', status: 'Resolved' },
    { caseId: 'DCM-2024-083', student: 'Chong Wei Ming', type: 'Campus Property Damage', date: '18 Oct 2026', status: 'Resolved' },
]);
</script>

<template>
    <HepaLayout title="Discipline" eyebrow="Student Affairs">
        <!-- Stat Cards -->
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 mb-3 sm:mb-4">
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
                <Input class="pl-9 h-9 bg-muted border-none placeholder:text-muted-foreground" placeholder="Search cases..." />
            </div>
            <Button size="sm" class="gap-2">
                <Scale class="size-4" /> New Case
            </Button>
        </div>

        <!-- Recent Cases -->
        <AppDataCard title="Recent Discipline Cases" icon="file" variant="section">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Case ID</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Student Name</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Type</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Date</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="c in disciplineCases" :key="c.caseId" class="border-b last:border-0 group">
                            <td class="py-3 font-mono text-xs">{{ c.caseId }}</td>
                            <td class="py-3 font-medium">{{ c.student }}</td>
                            <td class="py-3 text-muted-foreground">{{ c.type }}</td>
                            <td class="py-3 text-muted-foreground">{{ c.date }}</td>
                            <td class="py-3">
                                <Badge
                                    :variant="c.status === 'Pending' ? 'warning' : 'success'"
                                    class="text-[10px] px-2"
                                >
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
