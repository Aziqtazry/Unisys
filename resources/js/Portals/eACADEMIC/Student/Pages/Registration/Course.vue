<script setup lang="ts">
import { BookOpen, Calendar, Clock, MapPin, Search } from '@lucide/vue';
import StudentLayout from '../../Layouts/StudentLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Shared/Components/ui/card';
import { Badge } from '@/Shared/Components/ui/badge';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';
import { Item, ItemActions, ItemContent, ItemTitle } from '@/Shared/Components/ui/item';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/Shared/Components/ui/table';

const registeredCourses = [
    { code: 'CSF3103', title: 'Data Structures and Algorithms', credits: 3, group: 'A', lecturer: 'Dr. Ahmad', time: 'Mon 10:00 - 12:00', venue: 'DK1' },
    { code: 'CSF3203', title: 'Software Engineering', credits: 3, group: 'B', lecturer: 'Dr. Siti', time: 'Tue 14:00 - 16:00', venue: 'Lab 1' },
    { code: 'CSF3303', title: 'Database Systems', credits: 3, group: 'A', lecturer: 'Dr. Ali', time: 'Wed 08:00 - 10:00', venue: 'DK2' },
];
</script>

<template>
    <StudentLayout title="Course Registration" eyebrow="Registration">
        <div class="flex flex-col gap-6 mx-auto mt-6">
            <div class="flex justify-between items-end">
                
                <Button>
                    <BookOpen class="w-4 h-4 mr-2" />
                    Register New Course
                </Button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <Card class="md:col-span-2">
                    <CardHeader>
                        <CardTitle>Registered Courses</CardTitle>
                        <CardDescription>Courses you are currently registered for this semester.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div class="overflow-hidden rounded-md border">
                            <Table>
                                <TableHeader>
                                    <TableRow>
                                        <TableHead>Course Code</TableHead>
                                        <TableHead>Course Title</TableHead>
                                        <TableHead>Credits</TableHead>
                                        <TableHead>Group</TableHead>
                                    </TableRow>
                                </TableHeader>
                                <TableBody>
                                    <TableRow v-for="course in registeredCourses" :key="course.code">
                                        <TableCell class="font-medium">{{ course.code }}</TableCell>
                                        <TableCell>{{ course.title }}</TableCell>
                                        <TableCell>{{ course.credits }}</TableCell>
                                        <TableCell>
                                            <Badge variant="outline">{{ course.group }}</Badge>
                                        </TableCell>
                                    </TableRow>
                                    <TableRow v-if="registeredCourses.length === 0">
                                        <TableCell colspan="4" class="text-center py-6 text-muted-foreground">
                                            No courses registered.
                                        </TableCell>
                                    </TableRow>
                                </TableBody>
                            </Table>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Registration Status</CardTitle>
                        <CardDescription>Current semester overview</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <Item variant="muted" size="sm">
                            <ItemContent><ItemTitle>Semester</ItemTitle></ItemContent>
                            <ItemActions><Badge>Semester 1, 2023/2024</Badge></ItemActions>
                        </Item>
                        <Item variant="muted" size="sm">
                            <ItemContent><ItemTitle>Total Credits</ItemTitle></ItemContent>
                            <ItemActions class="font-bold">9 / 18</ItemActions>
                        </Item>
                        <Item variant="muted" size="sm">
                            <ItemContent><ItemTitle>Status</ItemTitle></ItemContent>
                            <ItemActions><Badge variant="default" class="bg-green-500">Active</Badge></ItemActions>
                        </Item>
                    </CardContent>
                </Card>
            </div>
        </div>
    </StudentLayout>
</template>
