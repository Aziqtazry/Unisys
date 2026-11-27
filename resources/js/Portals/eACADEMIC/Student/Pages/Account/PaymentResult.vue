<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    CheckCircle2,
    Clock,
    XCircle,
    CreditCard,
    ArrowLeft,
    Download,
} from '@lucide/vue';
import StudentLayout from '../../Layouts/StudentLayout.vue';
import { Button } from '@/Shared/Components/ui/button';
import { Card, CardContent } from '@/Shared/Components/ui/card';

interface Payable {
    id: number;
    matric_no: string;
    student_name: string;
    category: string;
    title: string;
    amount: string;
    status: string;
    ref_no: string | null;
    transaction_id: string | null;
    paid_at: string | null;
}

const props = defineProps<{
    status: string;
    title: string;
    message: string;
    payable: Payable | null;
}>();

const fmt = (n: number | string) =>
    new Intl.NumberFormat('en-MY', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(Number(n));

const icon = props.status === 'paid' ? CheckCircle2 : props.status === 'pending' ? Clock : XCircle;
const iconColor = props.status === 'paid' ? 'text-emerald-500' : props.status === 'pending' ? 'text-amber-500' : 'text-red-500';
const bgColor = props.status === 'paid' ? 'bg-emerald-50' : props.status === 'pending' ? 'bg-amber-50' : 'bg-red-50';
</script>

<template>
    <Head :title="title" />
    <StudentLayout :title="title" eyebrow="Student Account">
        <div class="flex flex-col items-center justify-center mx-auto mt-12 max-w-md">

            <!-- Status Icon -->
            <div :class="['flex items-center justify-center rounded-full p-6 mb-6', bgColor]">
                <component :is="icon" :class="['size-12', iconColor]" />
            </div>

            <!-- Title & Message -->
            <h1 class="text-2xl font-bold tracking-tight text-center">{{ title }}</h1>
            <p class="text-sm text-muted-foreground text-center mt-2 max-w-sm">{{ message }}</p>

            <!-- Payment Details Card -->
            <Card v-if="payable" class="w-full mt-8 shadow-sm">
                <CardContent class="p-6 space-y-4">
                    <div class="flex items-center gap-2 pb-3 border-b">
                        <CreditCard class="size-4 text-muted-foreground" />
                        <p class="text-sm font-semibold">Payment Details</p>
                    </div>

                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-muted-foreground">Item</span>
                            <span class="font-medium text-right">{{ payable.title }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-muted-foreground">Category</span>
                            <span class="font-medium">{{ payable.category }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-muted-foreground">Amount</span>
                            <span class="font-bold tabular-nums">RM {{ fmt(payable.amount) }}</span>
                        </div>
                        <div v-if="payable.ref_no" class="flex justify-between">
                            <span class="text-muted-foreground">Reference No</span>
                            <span class="font-mono text-xs">{{ payable.ref_no }}</span>
                        </div>
                        <div v-if="payable.transaction_id" class="flex justify-between">
                            <span class="text-muted-foreground">Transaction ID</span>
                            <span class="font-mono text-xs">{{ payable.transaction_id }}</span>
                        </div>
                        <div v-if="payable.paid_at" class="flex justify-between">
                            <span class="text-muted-foreground">Paid At</span>
                            <span class="font-medium">{{ new Date(payable.paid_at).toLocaleString('en-GB') }}</span>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Actions -->
            <div class="flex flex-col sm:flex-row gap-3 mt-8 w-full">
                <Button variant="outline" class="flex-1" as-child>
                    <Link href="/eacademic/student/account/payables">
                        <ArrowLeft class="size-4 mr-2" /> Back to Payables
                    </Link>
                </Button>
                <Button v-if="status === 'paid' && payable" variant="outline" class="flex-1" as-child>
                    <a :href="`/eacademic/student/account/payables/${payable.id}/receipt`" target="_blank">
                        <Download class="size-4 mr-2" /> Download Receipt
                    </a>
                </Button>
                <Button v-if="status === 'failed'" class="flex-1" as-child>
                    <Link href="/eacademic/student/account/payables">
                        <CreditCard class="size-4 mr-2" /> Try Again
                    </Link>
                </Button>
            </div>
        </div>
    </StudentLayout>
</template>
