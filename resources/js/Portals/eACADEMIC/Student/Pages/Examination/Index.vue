<script setup lang="ts">
import { FileText, LayoutDashboard } from '@lucide/vue';
import StudentLayout from '../../Layouts/StudentLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Shared/Components/ui/card';
import { Button } from '@/Shared/Components/ui/button';
</script>

<template>
    <StudentLayout title="Examination Overview" eyebrow="Examination">
        <div class="flex flex-col gap-6 mx-auto mt-6">
            

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-4">
                <Card class="hover:shadow-md transition-shadow">
                    <CardHeader>
                        <CardTitle>Results</CardTitle>
                        <CardDescription>View your semester grades and GPA summary.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Button variant="outline" as-child class="w-full">
                            <a href="/eacademic/student/examination/result">View Results</a>
                        </Button>
                    </CardContent>
                </Card>
                <Card class="hover:shadow-md transition-shadow">
                    <CardHeader>
                        <CardTitle>Final Schedule</CardTitle>
                        <CardDescription>Check your upcoming final examination timetable and venues.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Button variant="outline" as-child class="w-full">
                            <a href="/eacademic/student/examination/final">View Schedule</a>
                        </Button>
                    </CardContent>
                </Card>
                <Card class="hover:shadow-md transition-shadow">
                    <CardHeader>
                        <CardTitle>Performance</CardTitle>
                        <CardDescription>Track your cumulative academic performance across all semesters.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Button variant="outline" as-child class="w-full">
                            <a href="/eacademic/student/examination/performance">View Performance</a>
                        </Button>
                    </CardContent>
                </Card>
            </div>
        </div>
    </StudentLayout>
</template>
