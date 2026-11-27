<script setup lang="ts">
import { GraduationCap } from '@lucide/vue';
import StudentLayout from '../../Layouts/StudentLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Shared/Components/ui/card';
import { Button } from '@/Shared/Components/ui/button';
</script>

<template>
    <StudentLayout title="Graduation" eyebrow="Graduation">
        <div class="flex flex-col gap-6 mx-auto mt-6">
            

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <Card>
                    <CardHeader>
                        <CardTitle>Graduation Audit</CardTitle>
                        <CardDescription>Check if you have met all academic requirements to graduate.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Button variant="outline" as-child class="w-full">
                            <a href="/eacademic/student/graduation/audit">View Audit</a>
                        </Button>
                    </CardContent>
                </Card>

                <Card class="opacity-75">
                    <CardHeader>
                        <CardTitle>Convocation Registration</CardTitle>
                        <CardDescription>Registration for the upcoming convocation ceremony is currently closed.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Button variant="secondary" disabled class="w-full">Registration Closed</Button>
                    </CardContent>
                </Card>
            </div>
        </div>
    </StudentLayout>
</template>
