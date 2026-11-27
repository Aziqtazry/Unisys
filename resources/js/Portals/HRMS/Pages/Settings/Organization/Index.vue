<script setup lang="ts">
import HRMSLayout from '../../../Layouts/HRMSLayout.vue';
import { ref } from 'vue';
import {
    Tabs, TabsList, TabsTrigger, TabsContent,
} from '@/Shared/Components/ui/tabs';
import CategoriesTab from './Tabs/CategoriesTab.vue';
import PositionsTab from './Tabs/PositionsTab.vue';
import JobGradesTab from './Tabs/JobGradesTab.vue';
import SectionsTab from './Tabs/SectionsTab.vue';

const tabs = [
    { key: 'categories', label: 'Categories', component: CategoriesTab },
    { key: 'positions', label: 'Positions', component: PositionsTab },
    { key: 'grades', label: 'Job Grades', component: JobGradesTab },
    { key: 'sections', label: 'Sections', component: SectionsTab },
];

const activeTab = ref(tabs[0].key);
</script>

<template>
    <HRMSLayout title="Organization">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Organization</h1>
                <p class="mt-1 text-sm text-muted-foreground">Staff categories, positions, job grades, and sections.</p>
            </div>
        </div>

        <Tabs v-model="activeTab" class="w-full mt-6">
            <TabsList class="inline-flex h-auto w-max gap-1 rounded-xl border border-slate-200 bg-white p-1.5 shadow-sm">
                <TabsTrigger
                    v-for="tab in tabs"
                    :key="tab.key"
                    :value="tab.key"
                    class="rounded-lg px-3 py-1.5 text-sm font-medium data-[state=active]:bg-slate-900 data-[state=active]:text-white"
                >
                    {{ tab.label }}
                </TabsTrigger>
            </TabsList>

            <TabsContent v-for="tab in tabs" :key="tab.key" :value="tab.key" class="mt-6">
                <component :is="tab.component" />
            </TabsContent>
        </Tabs>
    </HRMSLayout>
</template>
