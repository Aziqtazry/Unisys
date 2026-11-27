<script setup lang="ts">
import HRMSLayout from '../../../Layouts/HRMSLayout.vue';
import { ref } from 'vue';
import {
    Tabs, TabsList, TabsTrigger, TabsContent,
} from '@/Shared/Components/ui/tabs';
import GeneralTab from './Tabs/GeneralTab.vue';
import AnnouncementsTab from './Tabs/AnnouncementsTab.vue';

const tabs = [
    { key: 'general', label: 'General', component: GeneralTab },
    { key: 'announcements', label: 'Announcements', component: AnnouncementsTab },
];

const activeTab = ref(tabs[0].key);
</script>

<template>
    <HRMSLayout title="System">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">System</h1>
                <p class="mt-1 text-sm text-muted-foreground">Application configuration and announcements.</p>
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
