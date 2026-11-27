<script setup lang="ts">
import { LogIn, LogOut } from '@lucide/vue';
import StudentLayout from '../../Layouts/StudentLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Shared/Components/ui/card';
import { Button } from '@/Shared/Components/ui/button';
import { Badge } from '@/Shared/Components/ui/badge';
import { Item, ItemActions, ItemContent, ItemDescription } from '@/Shared/Components/ui/item';
</script>

<template>
    <StudentLayout title="Check In / Out" eyebrow="Hostel">
        <div class="flex flex-col gap-6 mx-auto mt-6">
            

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <Card class="border-primary/50 relative overflow-hidden">
                    <Badge class="absolute right-3 top-3">Current Status</Badge>
                    <CardHeader>
                        <CardTitle>Check In Status</CardTitle>
                        <CardDescription>Session 2023/2024</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <Item size="sm" class="rounded-none border-b px-0">
                            <ItemContent><ItemDescription>Date Checked In</ItemDescription></ItemContent>
                            <ItemActions class="font-medium">01 Sep 2023</ItemActions>
                        </Item>
                        <Item size="sm" class="rounded-none border-b px-0">
                            <ItemContent><ItemDescription>Key Collected</ItemDescription></ItemContent>
                            <ItemActions><Badge variant="default" class="bg-green-500">Yes</Badge></ItemActions>
                        </Item>
                        <Item size="sm" class="rounded-none border-b px-0">
                            <ItemContent><ItemDescription>Inventory Checked</ItemDescription></ItemContent>
                            <ItemActions><Badge variant="default" class="bg-green-500">Completed</Badge></ItemActions>
                        </Item>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Checkout Process</CardTitle>
                        <CardDescription>Apply to checkout at the end of the semester.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <p class="text-sm text-muted-foreground mb-6">
                            You must return your keys and ensure the room is clean before completing the checkout process. Failure to do so may result in fines.
                        </p>
                        <Button variant="outline" class="w-full">
                            <LogOut class="w-4 h-4 mr-2" />
                            Initiate Checkout
                        </Button>
                    </CardContent>
                </Card>
            </div>
        </div>
    </StudentLayout>
</template>
