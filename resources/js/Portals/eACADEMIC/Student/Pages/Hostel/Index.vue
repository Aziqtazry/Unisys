<script setup lang="ts">
import { Home } from '@lucide/vue';
import StudentLayout from '../../Layouts/StudentLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Shared/Components/ui/card';
import { Button } from '@/Shared/Components/ui/button';
</script>

<template>
    <StudentLayout title="Hostel Overview" eyebrow="Hostel">
        <div class="flex flex-col gap-6 mx-auto mt-6">
            

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <Card>
                    <CardHeader>
                        <CardTitle>Booking & Applications</CardTitle>
                        <CardDescription>Apply for hostel placement or view booking status.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Button variant="outline" as-child class="w-full">
                            <a href="/eacademic/student/hostel/booking">Manage Booking</a>
                        </Button>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader>
                        <CardTitle>Check In / Check Out</CardTitle>
                        <CardDescription>Process your hostel room handover and keys.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Button variant="outline" as-child class="w-full">
                            <a href="/eacademic/student/hostel/check-in-out">Check In / Out Details</a>
                        </Button>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader>
                        <CardTitle>Room Change</CardTitle>
                        <CardDescription>Request to change your currently assigned room.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Button variant="outline" as-child class="w-full">
                            <a href="/eacademic/student/hostel/change">Request Change</a>
                        </Button>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader>
                        <CardTitle>Damage Complaint</CardTitle>
                        <CardDescription>Report broken facilities or maintenance issues in your room.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Button variant="outline" as-child class="w-full">
                            <a href="/eacademic/student/hostel/damage-complaint">Report Damage</a>
                        </Button>
                    </CardContent>
                </Card>
            </div>
        </div>
    </StudentLayout>
</template>
