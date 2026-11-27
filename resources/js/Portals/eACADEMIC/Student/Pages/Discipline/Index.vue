<script setup lang="ts">
import { ShieldAlert } from '@lucide/vue';
import StudentLayout from '../../Layouts/StudentLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Shared/Components/ui/card';
import { Button } from '@/Shared/Components/ui/button';
import { Badge } from '@/Shared/Components/ui/badge';
</script>

<template>
    <StudentLayout title="Discipline" eyebrow="Discipline">
        <div class="flex flex-col gap-6 mx-auto mt-6">
            

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <Card>
                    <CardHeader>
                        <div class="flex justify-between items-start">
                            <div>
                                <CardTitle>Discipline Records</CardTitle>
                                <CardDescription>Your current disciplinary status.</CardDescription>
                            </div>
                            <Badge variant="default" class="bg-green-500">Clear</Badge>
                        </div>
                    </CardHeader>
                    <CardContent>
                        <p class="text-sm text-muted-foreground">You have no active disciplinary records or warnings.</p>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Complaints</CardTitle>
                        <CardDescription>Submit or track a discipline-related complaint.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Button variant="outline" as-child class="w-full">
                            <a href="/eacademic/student/discipline/complaint">Manage Complaints</a>
                        </Button>
                    </CardContent>
                </Card>
            </div>
        </div>
    </StudentLayout>
</template>
