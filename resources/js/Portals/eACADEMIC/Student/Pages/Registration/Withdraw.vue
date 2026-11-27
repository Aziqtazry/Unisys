<script setup lang="ts">
import { LogOut } from '@lucide/vue';
import StudentLayout from '../../Layouts/StudentLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Shared/Components/ui/card';
import { Button } from '@/Shared/Components/ui/button';
</script>

<template>
    <StudentLayout title="Withdrawal" eyebrow="Registration">
        <div class="flex flex-col gap-6 mx-auto mt-6">
            

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <Card>
                    <CardHeader>
                        <CardTitle>Subject Withdrawal</CardTitle>
                        <CardDescription>Drop a specific registered course.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Button variant="outline" class="w-full">Apply for Subject Drop</Button>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader>
                        <CardTitle>Semester Deferment</CardTitle>
                        <CardDescription>Postpone your studies for the current semester.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Button variant="outline" class="w-full">Apply for Deferment</Button>
                    </CardContent>
                </Card>
                <Card class="border-destructive/50 shadow-sm">
                    <CardHeader>
                        <CardTitle class="text-destructive">Programme Withdrawal</CardTitle>
                        <CardDescription>Completely terminate your studies.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Button variant="destructive" class="w-full">Terminate Studies</Button>
                    </CardContent>
                </Card>
            </div>
        </div>
    </StudentLayout>
</template>
