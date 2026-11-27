<script setup lang="ts">
import { HeartHandshake, PhoneCall, CalendarPlus, Video } from '@lucide/vue';
import StudentLayout from '../../Layouts/StudentLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle, CardFooter } from '@/Shared/Components/ui/card';
import { Button } from '@/Shared/Components/ui/button';

const services = [
    { title: 'Academic Counseling', desc: 'Discuss study methods, time management, and academic stress.', icon: HeartHandshake },
    { title: 'Career Guidance', desc: 'Resume review, interview prep, and career path planning.', icon: HeartHandshake },
    { title: 'Personal Support', desc: 'Confidential sessions for personal challenges or mental health.', icon: HeartHandshake }
];
</script>

<template>
    <StudentLayout title="Counseling Services" eyebrow="Counseling">
        <div class="flex flex-col gap-6 mx-auto mt-6">
            <div class="text-center max-w-2xl mx-auto mb-6">
                <h1 class="text-4xl font-bold tracking-tight mb-3">We're here to listen</h1>
                <p class="text-muted-foreground text-lg">Professional, confidential counseling and psychological services available to all students.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <Card v-for="(svc, i) in services" :key="i" class="flex flex-col">
                    <CardHeader class="pb-4">
                        <div class="bg-primary/10 w-12 h-12 rounded-lg flex items-center justify-center mb-4">
                            <component :is="svc.icon" class="w-6 h-6 text-primary" />
                        </div>
                        <CardTitle>{{ svc.title }}</CardTitle>
                        <CardDescription class="mt-2">{{ svc.desc }}</CardDescription>
                    </CardHeader>
                    <CardFooter class="mt-auto pt-4">
                        <Button variant="outline" class="w-full">
                            <CalendarPlus class="w-4 h-4 mr-2" /> Book Session
                        </Button>
                    </CardFooter>
                </Card>
            </div>

            <Card class="mt-8 bg-muted/40 border-dashed">
                <CardContent class="flex flex-col md:flex-row items-center justify-between p-8 gap-6">
                    <div>
                        <h3 class="text-xl font-bold">Need immediate assistance?</h3>
                        <p class="text-muted-foreground mt-1">Our emergency helpline is available 24/7 for urgent mental health support.</p>
                    </div>
                    <div class="flex gap-4 w-full md:w-auto">
                        <Button class="flex-1 md:flex-none">
                            <PhoneCall class="w-4 h-4 mr-2" /> Call Helpline
                        </Button>
                    </div>
                </CardContent>
            </Card>
        </div>
    </StudentLayout>
</template>
