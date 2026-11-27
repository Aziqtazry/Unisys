<script setup lang="ts">
import { BedDouble, Calendar, Home, MapPin } from '@lucide/vue';
import StudentLayout from '../../Layouts/StudentLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle, CardFooter } from '@/Shared/Components/ui/card';
import { Button } from '@/Shared/Components/ui/button';
import { Badge } from '@/Shared/Components/ui/badge';
import { Item, ItemContent, ItemDescription, ItemTitle } from '@/Shared/Components/ui/item';
</script>

<template>
    <StudentLayout title="Hostel Booking" eyebrow="Hostel">
        <div class="flex flex-col gap-6 mx-auto mt-6">
            

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <Card class="border-primary/50 shadow-sm relative overflow-hidden">
                    <Badge class="absolute right-3 top-3">Current</Badge>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Home class="w-5 h-5" />
                            Kolej Kediaman Tun Dr. Ismail
                        </CardTitle>
                        <CardDescription>Academic Session 2023/2024</CardDescription>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <Item variant="muted" size="sm"><ItemContent><ItemDescription>Block</ItemDescription><ItemTitle>Block A (Lestari)</ItemTitle></ItemContent></Item>
                            <Item variant="muted" size="sm"><ItemContent><ItemDescription>Room No</ItemDescription><ItemTitle>A-04-12</ItemTitle></ItemContent></Item>
                            <Item variant="muted" size="sm"><ItemContent><ItemDescription>Room Type</ItemDescription><ItemTitle class="flex items-center gap-1"><BedDouble class="w-3 h-3"/> Twin Sharing</ItemTitle></ItemContent></Item>
                            <Item variant="muted" size="sm"><ItemContent><ItemDescription>Status</ItemDescription><ItemTitle><Badge variant="default" class="bg-green-500">Checked In</Badge></ItemTitle></ItemContent></Item>
                        </div>
                    </CardContent>
                    <CardFooter class="bg-muted/30 flex gap-3 pt-4 border-t">
                        <Button variant="outline" class="w-full">Report Damage</Button>
                        <Button variant="outline" class="w-full">Apply Checkout</Button>
                    </CardFooter>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Next Session Booking</CardTitle>
                        <CardDescription>Applications for Semester 2, 2023/2024</CardDescription>
                    </CardHeader>
                    <CardContent class="py-10 text-center">
                        <Calendar class="w-10 h-10 mx-auto text-muted-foreground mb-3 opacity-50" />
                        <h3 class="font-medium">Applications Not Open</h3>
                        <p class="text-sm text-muted-foreground mt-1">Hostel applications for the upcoming semester will open on 15 Nov 2023.</p>
                    </CardContent>
                </Card>
            </div>
        </div>
    </StudentLayout>
</template>
