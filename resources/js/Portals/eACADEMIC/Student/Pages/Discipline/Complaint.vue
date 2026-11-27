<script setup lang="ts">
import { FileWarning, Plus } from '@lucide/vue';
import StudentLayout from '../../Layouts/StudentLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Shared/Components/ui/card';
import { Button } from '@/Shared/Components/ui/button';
import { Badge } from '@/Shared/Components/ui/badge';
</script>

<template>
    <StudentLayout title="Discipline Complaint" eyebrow="Discipline">
        <div class="flex flex-col gap-6 mx-auto mt-6">
            <div class="flex justify-between items-end">
                
                <Button>
                    <Plus class="w-4 h-4 mr-2" />
                    New Complaint
                </Button>
            </div>

            <Card>
                <CardContent class="flex flex-col items-center justify-center py-20 text-center">
                    <div class="bg-muted p-4 rounded-full mb-4">
                        <FileWarning class="w-8 h-8 text-muted-foreground" />
                    </div>
                    <h3 class="text-lg font-semibold">No complaints found</h3>
                    <p class="text-muted-foreground max-w-sm mt-1">You have not submitted any complaints. Click the button above to file a new complaint.</p>
                </CardContent>
            </Card>
        </div>
    </StudentLayout>
</template>
