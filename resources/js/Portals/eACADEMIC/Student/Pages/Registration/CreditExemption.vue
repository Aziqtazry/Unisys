<script setup lang="ts">
import { FileUp, Search } from '@lucide/vue';
import StudentLayout from '../../Layouts/StudentLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Shared/Components/ui/card';
import { Button } from '@/Shared/Components/ui/button';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/Shared/Components/ui/table';
</script>

<template>
    <StudentLayout title="Credit Exemption" eyebrow="Registration">
        <div class="flex flex-col gap-6 mx-auto mt-6">
            <div class="flex justify-between items-end">
                
                <Button>
                    <FileUp class="w-4 h-4 mr-2" />
                    New Application
                </Button>
            </div>

            <Card>
                <CardHeader>
                    <CardTitle>Application History</CardTitle>
                    <CardDescription>Your previous credit exemption requests.</CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="rounded-md border">
                        <Table>
                            <TableHeader>
                                <TableRow>
                                    <TableHead>Date</TableHead>
                                    <TableHead>Previous Course</TableHead>
                                    <TableHead>Target Course</TableHead>
                                    <TableHead>Status</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow>
                                    <TableCell colspan="4" class="h-24 text-center text-muted-foreground">
                                        No applications found.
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
