<script setup lang="ts">
import { AlertCircle, Search } from '@lucide/vue';
import HepaLayout from '../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Badge } from '@/Shared/Components/ui/badge';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';

const issues = [
    { type: 'Academic Stress', description: 'Pressure from exam preparation and course workload', severity: 'High' },
    { type: 'Career Guidance', description: 'Uncertainty about post-graduation career path', severity: 'Medium' },
    { type: 'Financial Concern', description: 'Difficulty managing monthly living expenses', severity: 'Medium' },
    { type: 'Relationship Issue', description: 'Conflicts in personal and social relationships', severity: 'Low' },
    { type: 'Personality Issue', description: 'Self-esteem and confidence building challenges', severity: 'Low' },
];

const severityVariant = (sev: string) => {
    if (sev === 'High') return 'destructive';
    if (sev === 'Medium') return 'warning';
    return 'secondary';
};
</script>

<template>
    <HepaLayout title="Counseling Issues" eyebrow="Student Affairs">
        <div class="mb-4 flex items-center justify-between">
            <div class="relative w-64 sm:w-80">
                <Search class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                <Input class="pl-9 h-9 bg-muted border-none placeholder:text-muted-foreground" placeholder="Search issues..." />
            </div>
            <Button size="sm" class="gap-2">
                <AlertCircle class="size-4" /> New Issue
            </Button>
        </div>

        <AppDataCard title="Counseling Issue Types" icon="alert-circle" variant="section">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Issue Type</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Description</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Severity</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="issue in issues" :key="issue.type" class="border-b last:border-0 group">
                            <td class="py-3 font-medium">{{ issue.type }}</td>
                            <td class="py-3 text-muted-foreground">{{ issue.description }}</td>
                            <td class="py-3">
                                <Badge :variant="severityVariant(issue.severity)" class="text-[10px] px-2">
                                    {{ issue.severity }}
                                </Badge>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppDataCard>
    </HepaLayout>
</template>
