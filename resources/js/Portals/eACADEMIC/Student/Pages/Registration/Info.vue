<script setup lang="ts">
import { Calendar, Info, MapPin, Clock } from '@lucide/vue';
import StudentLayout from '../../Layouts/StudentLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Shared/Components/ui/card';
import { Badge } from '@/Shared/Components/ui/badge';
import { Item, ItemActions, ItemContent, ItemDescription, ItemMedia, ItemTitle } from '@/Shared/Components/ui/item';
</script>

<template>
    <StudentLayout title="Registration Info" eyebrow="Registration">
        <div class="flex flex-col gap-6 mx-auto mt-6">
            

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <Card>
                    <CardHeader>
                        <CardTitle>Academic Session</CardTitle>
                        <CardDescription>Current active semester information</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <Item size="sm" class="border-b rounded-none px-0">
                            <ItemContent><ItemDescription>Semester</ItemDescription></ItemContent>
                            <ItemActions class="font-bold">Semester 1, 2023/2024</ItemActions>
                        </Item>
                        <Item size="sm" class="border-b rounded-none px-0">
                            <ItemContent><ItemDescription>Study Week</ItemDescription></ItemContent>
                            <ItemActions>Week 7</ItemActions>
                        </Item>
                        <Item size="sm" class="border-b rounded-none px-0">
                            <ItemContent><ItemDescription>Status</ItemDescription></ItemContent>
                            <ItemActions><Badge variant="default" class="bg-green-500">Active Registration</Badge></ItemActions>
                        </Item>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Important Dates</CardTitle>
                        <CardDescription>Key milestones for course registration</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <Item>
                            <ItemMedia variant="icon" class="bg-primary/10">
                                <Calendar class="w-4 h-4 text-primary" />
                            </ItemMedia>
                            <ItemContent>
                                <ItemTitle>Course Registration Opens</ItemTitle>
                                <ItemDescription>01 Sep 2023 - 15 Sep 2023</ItemDescription>
                            </ItemContent>
                        </Item>
                        <Item>
                            <ItemMedia variant="icon" class="bg-primary/10">
                                <Info class="w-4 h-4 text-primary" />
                            </ItemMedia>
                            <ItemContent>
                                <ItemTitle>Add / Drop Period</ItemTitle>
                                <ItemDescription>16 Sep 2023 - 30 Sep 2023</ItemDescription>
                            </ItemContent>
                        </Item>
                    </CardContent>
                </Card>
            </div>
        </div>
    </StudentLayout>
</template>
