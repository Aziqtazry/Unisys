<script setup lang="ts">
import { Calendar as CalendarIcon, Clock, MapPin, User } from '@lucide/vue';
import StudentLayout from '../../Layouts/StudentLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Shared/Components/ui/card';
import { Badge } from '@/Shared/Components/ui/badge';

const schedule = [
    { day: 'Monday', classes: [{ time: '10:00 AM - 12:00 PM', course: 'CSF3103 Data Structures', venue: 'DK1', type: 'Lecture' }] },
    { day: 'Tuesday', classes: [{ time: '02:00 PM - 04:00 PM', course: 'CSF3203 Software Engineering', venue: 'Lab 1', type: 'Lab' }] },
    { day: 'Wednesday', classes: [{ time: '08:00 AM - 10:00 AM', course: 'CSF3303 Database Systems', venue: 'DK2', type: 'Lecture' }] },
    { day: 'Thursday', classes: [] },
    { day: 'Friday', classes: [] },
];
</script>

<template>
    <StudentLayout title="Class Timetable" eyebrow="Registration">
        <div class="flex flex-col gap-6 mx-auto mt-6">
            

            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <Card v-for="day in schedule" :key="day.day" class="flex flex-col">
                    <CardHeader class="pb-3 border-b bg-muted/20">
                        <CardTitle class="text-lg">{{ day.day }}</CardTitle>
                    </CardHeader>
                    <CardContent class="pt-4 flex-grow">
                        <div v-if="day.classes.length === 0" class="text-center py-8 text-muted-foreground text-sm">
                            No classes
                        </div>
                        <div v-else class="space-y-4">
                            <div v-for="(cls, index) in day.classes" :key="index" class="p-3 border rounded-lg bg-card shadow-sm space-y-3">
                                <div class="flex justify-between items-start gap-2">
                                    <span class="font-bold text-sm leading-tight">{{ cls.course }}</span>
                                    <Badge variant="secondary" class="text-[10px] px-1 py-0 h-4">{{ cls.type }}</Badge>
                                </div>
                                <div class="space-y-1.5">
                                    <div class="flex items-center text-xs text-muted-foreground">
                                        <Clock class="w-3.5 h-3.5 mr-1.5" />
                                        {{ cls.time }}
                                    </div>
                                    <div class="flex items-center text-xs text-muted-foreground">
                                        <MapPin class="w-3.5 h-3.5 mr-1.5" />
                                        {{ cls.venue }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </div>
    </StudentLayout>
</template>
