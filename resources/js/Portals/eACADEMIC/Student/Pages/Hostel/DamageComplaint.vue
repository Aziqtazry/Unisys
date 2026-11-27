<script setup lang="ts">
import { Wrench } from '@lucide/vue';
import StudentLayout from '../../Layouts/StudentLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Shared/Components/ui/card';
import { Button } from '@/Shared/Components/ui/button';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/Shared/Components/ui/table';
</script>

<template>
    <StudentLayout title="Damage Complaint" eyebrow="Hostel">
        <div class="flex flex-col gap-6 mx-auto mt-6">
            <div class="flex justify-between items-end">
                
                <Button>
                    <Wrench class="w-4 h-4 mr-2" />
                    Report Issue
                </Button>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>Recent Reports</CardTitle>
                    <CardDescription>Track the status of your maintenance requests.</CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="rounded-md border">
                        <Table>
                            <TableHeader>
                                <TableRow>
                                    <TableHead>Date Reported</TableHead>
                                    <TableHead>Issue Category</TableHead>
                                    <TableHead>Description</TableHead>
                                    <TableHead>Status</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow>
                                    <TableCell colspan="4" class="h-24 text-center text-muted-foreground">
                                        No maintenance reports found.
                                    </TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>
                    </div>
                </CardContent>
            </Card>
        </div>
    </StudentLayout>
</template>
