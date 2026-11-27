<script setup lang="ts">
import HRMSLayout from '../../../Layouts/HRMSLayout.vue';
import { ref } from 'vue';
import {
    Tabs, TabsList, TabsTrigger, TabsContent,
} from '@/Shared/Components/ui/tabs';
import ShiftsTab from './Tabs/ShiftsTab.vue';
import PublicHolidaysTab from './Tabs/PublicHolidaysTab.vue';
import HospitalsTab from './Tabs/HospitalsTab.vue';

const tabs = [
    { key: 'shifts', label: 'Shifts', component: ShiftsTab },
    { key: 'holidays', label: 'Holidays', component: PublicHolidaysTab },
    { key: 'hospitals', label: 'Hospitals', component: HospitalsTab },
];

const activeTab = ref(tabs[0].key);
</script>

<template>
    <HRMSLayout title="Calendar & Providers">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Calendar & Providers</h1>
                <p class="mt-1 text-sm text-muted-foreground">Shifts, public holidays, and approved medical providers.</p>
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
