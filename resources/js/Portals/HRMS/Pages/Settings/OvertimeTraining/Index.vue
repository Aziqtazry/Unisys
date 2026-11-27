<script setup lang="ts">
import HRMSLayout from '../../../Layouts/HRMSLayout.vue';
import { ref } from 'vue';
import {
    Tabs, TabsList, TabsTrigger, TabsContent,
} from '@/Shared/Components/ui/tabs';
import OvertimeTypesTab from './Tabs/OvertimeTypesTab.vue';
import TrainingAllowancesTab from './Tabs/TrainingAllowancesTab.vue';

const tabs = [
    { key: 'overtime', label: 'Overtime Types', component: OvertimeTypesTab },
    { key: 'training', label: 'Training Allowances', component: TrainingAllowancesTab },
];

const activeTab = ref(tabs[0].key);
</script>

<template>
    <HRMSLayout title="Overtime & Training">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Overtime & Training</h1>
                <p class="mt-1 text-sm text-muted-foreground">Overtime rates and training allowance configuration.</p>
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
