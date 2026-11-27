<script setup lang="ts">
import { RefreshCcw } from '@lucide/vue';
import StudentLayout from '../../Layouts/StudentLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Shared/Components/ui/card';
import { Button } from '@/Shared/Components/ui/button';
</script>

<template>
    <StudentLayout title="Programme Change" eyebrow="Registration">
        <div class="flex flex-col gap-6 mx-auto mt-6">
            

            <Card class="border-dashed bg-muted/20">
                <CardContent class="flex flex-col items-center justify-center py-16 text-center">
                    <div class="bg-primary/10 p-4 rounded-full mb-4">
                        <RefreshCcw class="w-8 h-8 text-primary" />
                    </div>
                    <h3 class="text-lg font-semibold">Ready to switch paths?</h3>
                    <p class="text-muted-foreground max-w-md mt-2 mb-6">
                        Before applying for a programme change, please consult with your academic advisor. Note that processing fees may apply.
                    </p>
                    <Button>Start Application</Button>
                </CardContent>
            </Card>
        </div>
    </StudentLayout>
</template>
