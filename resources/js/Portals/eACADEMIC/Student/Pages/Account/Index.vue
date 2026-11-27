<script setup lang="ts">
import { Wallet } from '@lucide/vue';
import StudentLayout from '../../Layouts/StudentLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Shared/Components/ui/card';
import { Button } from '@/Shared/Components/ui/button';
</script>

<template>
    <StudentLayout title="Student Account" eyebrow="Student Account">
        <div class="flex flex-col gap-6 mx-auto mt-6">
            

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <Card>
                    <CardHeader>
                        <CardTitle>Financial Statement</CardTitle>
                        <CardDescription>View your tuition fee invoices, payments, and outstanding balance.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Button variant="outline" as-child class="w-full">
                            <a href="/eacademic/student/account/financial-statement">View Statement</a>
                        </Button>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader>
                        <CardTitle>Payables & Online Payment</CardTitle>
                        <CardDescription>View and pay your outstanding fees, summons, and charges online.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Button variant="outline" as-child class="w-full">
                            <a href="/eacademic/student/account/payables">View Payables</a>
                        </Button>
                    </CardContent>
                </Card>
                <Card>
                    <CardHeader>
                        <CardTitle>Sponsorship & Loans</CardTitle>
                        <CardDescription>Manage your PTPTN or other sponsorship details.</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <Button variant="outline" class="w-full">View Details</Button>
                    </CardContent>
                </Card>
            </div>
        </div>
    </StudentLayout>
</template>
