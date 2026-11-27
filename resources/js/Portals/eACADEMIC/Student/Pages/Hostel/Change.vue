<script setup lang="ts">
import { ArrowRightLeft } from '@lucide/vue';
import StudentLayout from '../../Layouts/StudentLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Shared/Components/ui/card';
import { Button } from '@/Shared/Components/ui/button';
</script>

<template>
    <StudentLayout title="Room Change" eyebrow="Hostel">
        <div class="flex flex-col gap-6 mx-auto mt-6">
            

            <Card class="border-dashed">
                <CardContent class="flex flex-col items-center justify-center py-16 text-center">
                    <div class="bg-muted p-4 rounded-full mb-4">
                        <ArrowRightLeft class="w-8 h-8 text-muted-foreground" />
                    </div>
                    <h3 class="text-lg font-semibold">Change Requests Closed</h3>
                    <p class="text-muted-foreground max-w-sm mt-1">
                        The room change application period for the current semester has ended. If you have an emergency or special requirement, please visit the hostel management office.
                    </p>
                    <Button variant="outline" class="mt-6">View Previous Requests</Button>
                </CardContent>
            </Card>
        </div>
    </StudentLayout>
</template>
