<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head } from '@inertiajs/vue3';
import {
    CreditCard,
    Loader2,
    Receipt,
    Wallet,
    AlertCircle,
    CheckCircle2,
    Clock,
    XCircle,
    Download,
} from '@lucide/vue';
import StudentLayout from '../../Layouts/StudentLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Badge } from '@/Shared/Components/ui/badge';
import { Button } from '@/Shared/Components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/Shared/Components/ui/card';
import {
    Table, TableBody, TableCell, TableHead, TableHeader, TableRow,
} from '@/Shared/Components/ui/table';

interface Payable {
    id: number;
    matric_no: string;
    student_name: string;
    category: string;
    title: string;
    description: string | null;
    amount: string;
    status: 'unpaid' | 'pending' | 'paid' | 'failed' | 'cancelled';
    bill_code: string | null;
    ref_no: string | null;
    transaction_id: string | null;
    paid_at: string | null;
    created_at: string;
}

const props = defineProps<{
    payables: Payable[];
    paymentsEnabled: boolean;
    student: {
        name: string;
        matricNo: string;
        icPassport: string;
        email: string;
        phone: string;
        programme: string;
    };
}>();

const payingId = ref<number | null>(null);

const fmt = (n: number | string) =>
    new Intl.NumberFormat('en-MY', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(Number(n));

const statusConfig: Record<string, { label: string; variant: string; icon: any; tone: string }> = {
    unpaid:   { label: 'Unpaid',   variant: 'destructive', icon: AlertCircle,   tone: 'text-red-600' },
    pending:  { label: 'Pending',  variant: 'warning',     icon: Clock,         tone: 'text-amber-600' },
    paid:     { label: 'Paid',     variant: 'success',     icon: CheckCircle2,  tone: 'text-emerald-600' },
    failed:   { label: 'Failed',   variant: 'destructive', icon: XCircle,       tone: 'text-red-600' },
    cancelled:{ label: 'Cancelled',variant: 'muted',        icon: XCircle,       tone: 'text-muted-foreground' },
};

const totals = computed(() => {
    const unpaid = props.payables.filter(p => p.status === 'unpaid');
    const pending = props.payables.filter(p => p.status === 'pending');
    const failed = props.payables.filter(p => p.status === 'failed');
    const paid = props.payables.filter(p => p.status === 'paid');
    return {
        outstanding: unpaid.concat(pending).concat(failed).reduce((s, p) => s + Number(p.amount), 0),
        paid: paid.reduce((s, p) => s + Number(p.amount), 0),
        unpaidCount: unpaid.length + pending.length + failed.length,
    };
});

const handlePay = async (payable: Payable) => {
    if (payable.status !== 'unpaid' && payable.status !== 'failed') return;
    payingId.value = payable.id;
    try {
        const resp = await fetch(`/eacademic/student/account/payables/${payable.id}/pay`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content || '',
            },
            body: JSON.stringify({
                email: props.student.email,
                phone: props.student.phone,
            }),
        });
        const data = await resp.json();
        if (data.payment_url) {
            window.location.href = data.payment_url;
        } else if (data.message) {
            alert(data.message);
            payingId.value = null;
        }
    } catch (e) {
        alert('Failed to initiate payment. Please try again.');
        payingId.value = null;
    }
};
</script>

<template>
    <Head title="Payables" />
    <StudentLayout title="Payables" eyebrow="Student Account">
        <div class="flex flex-col gap-6 mx-auto mt-6">

            <!-- Page Header -->
            <div>
                <h1 class="text-2xl font-bold tracking-tight">{{ paymentsEnabled ? 'Payables & Online Payment' : 'Payables' }}</h1>
                <p v-if="paymentsEnabled" class="text-sm text-muted-foreground mt-1">
                    View and pay your outstanding fees, summons, and charges securely via ToyyibPay (FPX / Credit Card).
                </p>
                <p v-else class="text-sm text-muted-foreground mt-1">
                    View sample fees, charges, and receipts.
                </p>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <Card class="shadow-sm border-destructive/20">
                    <CardHeader class="flex flex-row items-center justify-between pb-2">
                        <p class="text-sm font-medium text-muted-foreground">Outstanding</p>
                        <div class="flex items-center justify-center rounded-md bg-red-50 p-2">
                            <Wallet class="size-4 text-red-600" />
                        </div>
                    </CardHeader>
                    <CardContent>
                        <p class="text-2xl font-bold tracking-tight text-destructive">RM {{ fmt(totals.outstanding) }}</p>
                        <p class="text-xs text-muted-foreground mt-1">{{ totals.unpaidCount }} item(s) awaiting payment</p>
                    </CardContent>
                </Card>

                <Card class="shadow-sm border-emerald-500/20">
                    <CardHeader class="flex flex-row items-center justify-between pb-2">
                        <p class="text-sm font-medium text-muted-foreground">Total Paid</p>
                        <div class="flex items-center justify-center rounded-md bg-emerald-50 p-2">
                            <CheckCircle2 class="size-4 text-emerald-600" />
                        </div>
                    </CardHeader>
                    <CardContent>
                        <p class="text-2xl font-bold tracking-tight text-emerald-600">RM {{ fmt(totals.paid) }}</p>
                        <p class="text-xs text-muted-foreground mt-1">All completed payments</p>
                    </CardContent>
                </Card>

                <Card class="shadow-sm">
                    <CardHeader class="flex flex-row items-center justify-between pb-2">
                        <p class="text-sm font-medium text-muted-foreground">Student</p>
                        <div class="flex items-center justify-center rounded-md bg-muted p-2">
                            <Receipt class="size-4 text-muted-foreground" />
                        </div>
                    </CardHeader>
                    <CardContent>
                        <p class="text-sm font-bold tracking-tight">{{ student.name }}</p>
                        <p class="text-xs text-muted-foreground mt-1">{{ student.matricNo }}</p>
                    </CardContent>
                </Card>
            </div>

            <!-- Payables Table -->
            <AppDataCard title="Payable Items" icon="credit-card" class="shadow-sm">
                <Table v-if="payables.length > 0">
                    <TableHeader>
                        <TableRow class="bg-muted/50">
                            <TableHead class="font-bold uppercase text-xs tracking-wider">Date</TableHead>
                            <TableHead class="font-bold uppercase text-xs tracking-wider">Category</TableHead>
                            <TableHead class="font-bold uppercase text-xs tracking-wider">Description</TableHead>
                            <TableHead class="text-right font-bold uppercase text-xs tracking-wider">Amount (RM)</TableHead>
                            <TableHead class="font-bold uppercase text-xs tracking-wider">Status</TableHead>
                            <TableHead class="text-right font-bold uppercase text-xs tracking-wider">Action</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-for="p in payables" :key="p.id" class="hover:bg-muted/30">
                            <TableCell class="whitespace-nowrap text-sm text-muted-foreground">
                                {{ new Date(p.created_at).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }) }}
                            </TableCell>
                            <TableCell>
                                <Badge variant="outline" class="text-[10px]">{{ p.category }}</Badge>
                            </TableCell>
                            <TableCell>
                                <p class="font-medium">{{ p.title }}</p>
                                <p v-if="p.description" class="text-xs text-muted-foreground mt-0.5">{{ p.description }}</p>
                                <p v-if="p.ref_no" class="text-xs text-muted-foreground/70 font-mono mt-0.5">Ref: {{ p.ref_no }}</p>
                            </TableCell>
                            <TableCell class="text-right tabular-nums font-medium">{{ fmt(p.amount) }}</TableCell>
                            <TableCell>
                                <div class="flex items-center gap-1.5">
                                    <component
                                        :is="statusConfig[p.status]?.icon"
                                        class="size-3.5"
                                        :class="statusConfig[p.status]?.tone"
                                    />
                                    <Badge :variant="statusConfig[p.status]?.variant" class="text-[10px]">
                                        {{ statusConfig[p.status]?.label || p.status }}
                                    </Badge>
                                </div>
                            </TableCell>
                            <TableCell class="text-right">
                                <Button
                                    v-if="paymentsEnabled && p.status === 'unpaid'"
                                    size="sm"
                                    :disabled="payingId === p.id"
                                    @click="handlePay(p)"
                                >
                                    <Loader2 v-if="payingId === p.id" class="size-3.5 mr-1.5 animate-spin" />
                                    <CreditCard v-else class="size-3.5 mr-1.5" />
                                    Pay Now
                                </Button>
                                <Button
                                    v-else-if="paymentsEnabled && p.status === 'failed'"
                                    size="sm"
                                    variant="destructive"
                                    :disabled="payingId === p.id"
                                    @click="handlePay(p)"
                                >
                                    <Loader2 v-if="payingId === p.id" class="size-3.5 mr-1.5 animate-spin" />
                                    <CreditCard v-else class="size-3.5 mr-1.5" />
                                    Retry Payment
                                </Button>
                                <div v-if="p.status === 'paid' && p.paid_at" class="flex items-center gap-1">
                                    <span class="text-xs text-muted-foreground">
                                        {{ new Date(p.paid_at).toLocaleDateString('en-GB') }}
                                    </span>
                                    <Button variant="ghost" size="icon" class="size-7 text-muted-foreground hover:text-primary hover:bg-primary/10" title="Download Receipt" as-child>
                                        <a :href="`/eacademic/student/account/payables/${p.id}/receipt`" target="_blank">
                                            <Download class="size-3.5" />
                                        </a>
                                    </Button>
                                </div>
                                <span v-else class="text-xs text-muted-foreground">—</span>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>

                <!-- Empty State -->
                <div v-else class="flex flex-col items-center justify-center py-16 text-center">
                    <div class="rounded-full bg-muted p-4 mb-4">
                        <CheckCircle2 class="size-8 text-emerald-500" />
                    </div>
                    <p class="text-sm font-medium">No payable items</p>
                    <p class="text-xs text-muted-foreground mt-1">You have no outstanding fees or charges at this time.</p>
                </div>
            </AppDataCard>
        </div>
    </StudentLayout>
</template>
