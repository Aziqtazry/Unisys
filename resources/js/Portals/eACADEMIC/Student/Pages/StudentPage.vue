<script setup lang="ts">
import { AlertCircle, Construction, Hammer } from '@lucide/vue';
import StudentLayout from '../Layouts/StudentLayout.vue';
import { Badge } from '@/Shared/Components/ui/badge';
import { Button } from '@/Shared/Components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Shared/Components/ui/card';
import { Empty, EmptyContent, EmptyDescription, EmptyHeader, EmptyMedia, EmptyTitle } from '@/Shared/Components/ui/empty';

defineProps<{
    title: string;
    section: string;
    description: string;
    status: string;
}>();
</script>

<template>
    <StudentLayout :title="title":eyebrow="section">
        
        <div class="flex flex-col gap-6 mx-auto mt-6">
            
            <Card>
                <CardHeader class="pb-8">
                    <div class="flex items-center gap-3 mb-2">
                        <Badge variant="outline"class="text-xs">{{ status }}</Badge>
                        <Badge variant="secondary">{{ section }}</Badge>
                    </div>
                    <CardTitle class="text-3xl font-bold">{{ title }}</CardTitle>
                    <CardDescription class="text-base max-w-2xl mt-2 leading-relaxed">{{ description }}</CardDescription>
                </CardHeader>
            </Card>

            <Card class="bg-muted/50 border-dashed">
                <CardContent class="py-16">
                    <Empty class="max-w-md mx-auto text-center">
                        <EmptyHeader>
                            <EmptyMedia variant="icon"class="bg-background border size-16 mx-auto mb-4">
                                <Hammer class="size-8"/>
                            </EmptyMedia>
                            <EmptyTitle class="text-xl">Module Under Construction</EmptyTitle>
                            <EmptyDescription class="mt-2">
                                We are currently migrating the <strong>{{ title }}</strong> module to the new interface. Please check back later or use the legacy portal.
                            </EmptyDescription>
                        </EmptyHeader>
                        <EmptyContent class="mt-6 flex justify-center gap-3">
                            <Button variant="outline"as-child>
                                <a href="/eacademic/student/dashboard">Go to Student Portal</a>
                            </Button>
                            <Button as-child>
                                <a href="/eacademic/student/dashboard">Back to Dashboard</a>
                            </Button>
                        </EmptyContent>
                    </Empty>
                </CardContent>
            </Card>

        </div>

    </StudentLayout>
</template>
