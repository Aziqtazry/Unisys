<script setup lang="ts">
import { HeartHandshake, Search } from '@lucide/vue';
import HepaLayout from '../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Badge } from '@/Shared/Components/ui/badge';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';

const applications = [
    { student: 'Nurul Aisyah Binti Hassan', matricNo: '2022101101', issueType: 'Academic Stress', counselor: 'Dr. Lim Wei Jie', date: '24 Oct 2026', status: 'Pending' },
    { student: 'Muhammad Irfan bin Ali', matricNo: '2022101102', issueType: 'Career Guidance', counselor: 'Dr. Raja Amirah', date: '23 Oct 2026', status: 'Scheduled' },
    { student: 'Sarah Lim Wei Ling', matricNo: '2022101103', issueType: 'Personality Issue', counselor: 'Dr. Lim Wei Jie', date: '22 Oct 2026', status: 'Completed' },
    { student: 'Aminah binti Rahman', matricNo: '2022101104', issueType: 'Financial Concern', counselor: 'Dr. Tan Kok Wei', date: '21 Oct 2026', status: 'Pending' },
    { student: 'Ahmad Zaki bin Yusof', matricNo: '2022101105', issueType: 'Relationship Issue', counselor: 'Dr. Raja Amirah', date: '20 Oct 2026', status: 'Scheduled' },
    { student: 'Fatimah Zohra Abdullah', matricNo: '2022101106', issueType: 'Academic Stress', counselor: 'Dr. Farah Lyana', date: '19 Oct 2026', status: 'Completed' },
    { student: 'Chong Wei Ming', matricNo: '2022101107', issueType: 'Career Guidance', counselor: 'Dr. Noorashikin', date: '18 Oct 2026', status: 'Pending' },
];

const statusVariant = (s: string) => {
    if (s === 'Completed') return 'success';
    if (s === 'Scheduled') return 'secondary';
    return 'warning';
};
</script>

<template>
    <HepaLayout title="Counseling Applications" eyebrow="Student Affairs">
        <div class="mb-4 flex items-center justify-between">
            <div class="relative w-64 sm:w-80">
                <Search class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                <Input class="pl-9 h-9 bg-muted border-none placeholder:text-muted-foreground" placeholder="Search applications..." />
            </div>
            <Button size="sm" class="gap-2">
                <HeartHandshake class="size-4" /> New Application
            </Button>
        </div>

        <AppDataCard title="Counseling Applications" icon="activity" variant="section">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Student Name</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Matric No</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Issue Type</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Counselor Assigned</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Date</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="app in applications" :key="app.matricNo" class="border-b last:border-0 group">
                            <td class="py-3 font-medium">{{ app.student }}</td>
                            <td class="py-3 font-mono text-xs">{{ app.matricNo }}</td>
                            <td class="py-3 text-muted-foreground">{{ app.issueType }}</td>
                            <td class="py-3">{{ app.counselor }}</td>
                            <td class="py-3 text-muted-foreground">{{ app.date }}</td>
                            <td class="py-3">
                                <Badge :variant="statusVariant(app.status)" class="text-[10px] px-2">
                                    {{ app.status }}
                                </Badge>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppDataCard>
    </HepaLayout>
</template>
