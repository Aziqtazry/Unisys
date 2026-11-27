<script setup lang="ts">
import HRMSLayout from '../../Layouts/HRMSLayout.vue';
import { ref, computed } from 'vue';
import { Search, Eye, Download } from '@lucide/vue';
import AppDataCard from '@/Shared/Components/AppDataCard.vue';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';
import { Badge } from '@/Shared/Components/ui/badge';
import {
    Table, TableBody, TableCell, TableHead, TableHeader, TableRow,
} from '@/Shared/Components/ui/table';
import {
    Select, SelectContent, SelectItem, SelectTrigger, SelectValue,
} from '@/Shared/Components/ui/select';

type Payslip = {
    id: number;
    month: string;
    year: number;
    payDate: string;
    gross: number;
    net: number;
    EPF: number;
    SOCSO: number;
    tax: number;
    status: 'Paid' | 'Pending';
};

const payslips = ref<Payslip[]>([
    { id: 1, month: 'July', year: 2026, payDate: '30 Jul 2026', gross: 6850.00, net: 5962.40, EPF: 788.25, SOCSO: 38.75, tax: 60.60, status: 'Pending' },
    { id: 2, month: 'June', year: 2026, payDate: '30 Jun 2026', gross: 6850.00, net: 5962.40, EPF: 788.25, SOCSO: 38.75, tax: 60.60, status: 'Paid' },
    { id: 3, month: 'May', year: 2026, payDate: '31 May 2026', gross: 6850.00, net: 5962.40, EPF: 788.25, SOCSO: 38.75, tax: 60.60, status: 'Paid' },
    { id: 4, month: 'April', year: 2026, payDate: '30 Apr 2026', gross: 6850.00, net: 5962.40, EPF: 788.25, SOCSO: 38.75, tax: 60.60, status: 'Paid' },
    { id: 5, month: 'March', year: 2026, payDate: '31 Mar 2026', gross: 6850.00, net: 5962.40, EPF: 788.25, SOCSO: 38.75, tax: 60.60, status: 'Paid' },
    { id: 6, month: 'February', year: 2026, payDate: '28 Feb 2026', gross: 6850.00, net: 5934.80, EPF: 788.25, SOCSO: 38.75, tax: 88.20, status: 'Paid' },
    { id: 7, month: 'January', year: 2026, payDate: '31 Jan 2026', gross: 6850.00, net: 5934.80, EPF: 788.25, SOCSO: 38.75, tax: 88.20, status: 'Paid' },
    { id: 8, month: 'December', year: 2025, payDate: '31 Dec 2025', gross: 6850.00, net: 5934.80, EPF: 788.25, SOCSO: 38.75, tax: 88.20, status: 'Paid' },
]);

const yearFilter = ref<number>(2026);
const searchQuery = ref('');

const yearOptions = [2026, 2025, 2024, 2023];

const filteredPayslips = computed(() => {
    return payslips.value.filter((p) => {
        const matchesYear = p.year === yearFilter.value;
        const matchesSearch = p.month.toLowerCase().includes(searchQuery.value.toLowerCase());
        return matchesYear && matchesSearch;
    });
});

function formatCurrency(value: number): string {
    return `RM ${value.toLocaleString('en-MY', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
}

function viewPayslip(payslip: Payslip) {
    alert(`View payslip for ${payslip.month} ${payslip.year}`);
}

function downloadPayslip(payslip: Payslip) {
    alert(`Download payslip for ${payslip.month} ${payslip.year}`);
}
</script>

<template>
    <HRMSLayout title="My Payslips">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">My Payslips</h1>
                <p class="mt-1 text-sm text-muted-foreground">View and download your monthly payslips and earnings breakdown.</p>
            </div>
            <Button variant="outline" @click="downloadPayslip(payslips[0])">
                <Download class="size-4" />
                Export All
            </Button>
        </div>

        <AppDataCard title="Payslip Records" icon="file" variant="section" class="mt-6">
            <template #actions>
                <Badge variant="muted">{{ filteredPayslips.length }} of {{ payslips.length }}</Badge>
            </template>

            <div class="flex flex-wrap items-center gap-3 border-b p-4">
                <div class="relative flex-1 min-w-[200px]">
                    <Search class="absolute left-3 top-1/2 -translate-y-1/2 size-4 text-muted-foreground" />
                    <Input v-model="searchQuery" placeholder="Search by month..." class="pl-9" />
                </div>
                <Select v-model="yearFilter">
                    <SelectTrigger class="w-[140px]">
                        <SelectValue />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem v-for="y in yearOptions" :key="y" :value="y.toString()">
                            {{ y }}
                        </SelectItem>
                    </SelectContent>
                </Select>
            </div>

            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Month</TableHead>
                        <TableHead>Pay Date</TableHead>
                        <TableHead>Gross Pay</TableHead>
                        <TableHead>EPF</TableHead>
                        <TableHead>SOCSO</TableHead>
                        <TableHead>Tax</TableHead>
                        <TableHead>Net Pay</TableHead>
                        <TableHead>Status</TableHead>
                        <TableHead class="text-right">Actions</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="payslip in filteredPayslips" :key="payslip.id">
                        <TableCell class="font-semibold">{{ payslip.month }}</TableCell>
                        <TableCell>{{ payslip.payDate }}</TableCell>
                        <TableCell class="text-muted-foreground">{{ formatCurrency(payslip.gross) }}</TableCell>
                        <TableCell class="text-muted-foreground">{{ formatCurrency(payslip.EPF) }}</TableCell>
                        <TableCell class="text-muted-foreground">{{ formatCurrency(payslip.SOCSO) }}</TableCell>
                        <TableCell class="text-muted-foreground">{{ formatCurrency(payslip.tax) }}</TableCell>
                        <TableCell class="font-semibold">{{ formatCurrency(payslip.net) }}</TableCell>
                        <TableCell>
                            <Badge :variant="payslip.status === 'Paid' ? 'default' : 'secondary'">
                                {{ payslip.status }}
                            </Badge>
                        </TableCell>
                        <TableCell class="text-right">
                            <div class="flex justify-end gap-1">
                                <Button variant="ghost" size="icon-sm" @click="viewPayslip(payslip)" title="View payslip">
                                    <Eye class="size-4" />
                                </Button>
                                <Button variant="ghost" size="icon-sm" @click="downloadPayslip(payslip)" title="Download PDF">
                                    <Download class="size-4" />
                                </Button>
                            </div>
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="filteredPayslips.length === 0">
                        <TableCell colspan="9" class="text-center text-muted-foreground py-8">
                            No payslips found for this period.
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </AppDataCard>
    </HRMSLayout>
</template>
