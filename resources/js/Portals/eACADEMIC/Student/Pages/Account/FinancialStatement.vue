<script setup lang="ts">
import { ref, computed } from 'vue';
import {
    Download,
    Printer,
    CreditCard,
    GraduationCap,
} from '@lucide/vue';
import StudentLayout from '../../Layouts/StudentLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Button } from '@/Shared/Components/ui/button';
import {
    Sheet,
    SheetContent,
    SheetDescription,
    SheetHeader,
    SheetTitle,
} from '@/Shared/Components/ui/sheet';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/Shared/Components/ui/table';
import { Badge } from '@/Shared/Components/ui/badge';
import { Separator } from '@/Shared/Components/ui/separator';

interface SemesterItem {
    date: string;
    description: string;
    type: 'Tuition Fee' | 'Hostel' | 'Library' | 'Registration' | 'Service' | 'Payment' | 'Exemption';
    debit: number;
    credit: number;
}

interface Semester {
    id: number;
    session: string;        // "2 / 20222023"
    rawDebit: number;
    rawCredit: number;
    rawExemption: number;
    items: SemesterItem[];
}

const student = {
    name: 'Demo Student',
    matricNo: 'DEMO-001',
    icPassport: 'DEMO-ID-001',
    address: 'Demo Campus Residence',
    phone: '0100000000',
    sponsor: 'L01 - Persendirian',
    programme: 'Bachelor of Electronic Engineering with Honours',
};

const semesters: Semester[] = [
    {
        id: 1,
        session: '2 / 20222023',
        rawDebit: 1999,
        rawCredit: 1999,
        rawExemption: 0,
        items: [
            { date: '15 Aug 2023', description: 'Tuition Fee',                  type: 'Tuition Fee',    debit: 1899, credit: 0 },
            { date: '20 Aug 2023', description: 'Student Service Fee',          type: 'Service',        debit: 100,  credit: 0 },
            { date: '05 Sep 2023', description: 'PTPTN Loan Disbursement',      type: 'Payment',        debit: 0,    credit: 1999 },
        ],
    },
    {
        id: 2,
        session: '1 / 20232024',
        rawDebit: 1608,
        rawCredit: 1608,
        rawExemption: 0,
        items: [
            { date: '12 Sep 2023', description: 'Tuition Fee',                  type: 'Tuition Fee',    debit: 1508, credit: 0 },
            { date: '12 Sep 2023', description: 'Hostel Fee',                   type: 'Hostel',         debit: 100,  credit: 0 },
            { date: '20 Oct 2023', description: 'PTPTN Loan Disbursement',      type: 'Payment',        debit: 0,    credit: 1608 },
        ],
    },
    {
        id: 3,
        session: '2 / 20232024',
        rawDebit: 910,
        rawCredit: 910,
        rawExemption: 0,
        items: [
            { date: '10 Mar 2024', description: 'Tuition Fee',                  type: 'Tuition Fee',    debit: 910,  credit: 0 },
            { date: '22 Mar 2024', description: 'PTPTN Loan Disbursement',      type: 'Payment',        debit: 0,    credit: 910 },
        ],
    },
    {
        id: 4,
        session: '1 / 20242025',
        rawDebit: 912,
        rawCredit: 912,
        rawExemption: 0,
        items: [
            { date: '15 Sep 2024', description: 'Tuition Fee',                  type: 'Tuition Fee',    debit: 912,  credit: 0 },
            { date: '02 Oct 2024', description: 'PTPTN Loan Disbursement',      type: 'Payment',        debit: 0,    credit: 912 },
        ],
    },
    {
        id: 5,
        session: '2 / 20242025',
        rawDebit: 910,
        rawCredit: 700,
        rawExemption: 0,
        items: [
            { date: '12 Mar 2025', description: 'Tuition Fee',                  type: 'Tuition Fee',    debit: 910,  credit: 0 },
            { date: '20 Mar 2025', description: 'PTPTN Loan Disbursement',      type: 'Payment',        debit: 0,    credit: 700 },
        ],
    },
    {
        id: 6,
        session: '1 / 20252026',
        rawDebit: 910,
        rawCredit: 0,
        rawExemption: 0,
        items: [
            { date: '10 Sep 2025', description: 'Tuition Fee',                  type: 'Tuition Fee',    debit: 910,  credit: 0 },
        ],
    },
    {
        id: 7,
        session: '2 / 20252026',
        rawDebit: 250,
        rawCredit: 0,
        rawExemption: 0,
        items: [
            { date: '15 Mar 2026', description: 'Tuition Fee',                  type: 'Tuition Fee',    debit: 150,  credit: 0 },
            { date: '15 Mar 2026', description: 'Hostel Fee',                   type: 'Hostel',         debit: 100,  credit: 0 },
        ],
    },
];

const totalDebit     = computed(() => semesters.reduce((s, x) => s + x.rawDebit, 0));
const totalCredit    = computed(() => semesters.reduce((s, x) => s + x.rawCredit, 0));
const totalExemption = computed(() => semesters.reduce((s, x) => s + x.rawExemption, 0));
const outstanding    = computed(() => totalDebit.value - totalCredit.value - totalExemption.value);

const fmt = (n: number) =>
    new Intl.NumberFormat('en-MY', { minimumFractionDigits: 0, maximumFractionDigits: 0 }).format(n);

const selectedSemester = ref<Semester | null>(null);
const drawerOpen = ref(false);

const openDetails = (sem: Semester) => {
    selectedSemester.value = sem;
    drawerOpen.value = true;
};

const drawerTotals = computed(() => {
    const s = selectedSemester.value;
    if (!s) return { debit: 0, credit: 0, net: 0 };
    const debit  = s.items.reduce((sum, it) => sum + it.debit, 0);
    const credit = s.items.reduce((sum, it) => sum + it.credit, 0);
    return { debit, credit, net: debit - credit };
});

const handlePayNow = (sem: Semester) => {
    // TODO: redirect to the external payment system with student + semester + amount context
    window.alert(
        `Redirect to external payment system would go here.\n` +
        `Student: ${student.name} (${student.matricNo})\n` +
        `Semester: ${sem.session}\n` +
        `Amount due: RM ${fmt(drawerTotals.value.net)}`,
    );
};
</script>

<template>
    <StudentLayout title="Financial Statement" eyebrow="Student Account">
        <div class="flex flex-col gap-6 mx-auto mt-6">

            <!-- Page Header: actions -->
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight">Financial Statement</h1>
                    <p class="text-sm text-muted-foreground mt-1">
                        Itemized statement of charges, payments, and exemptions by semester.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <Button variant="outline" size="sm">
                        <Printer class="size-4 mr-2" /> Print
                    </Button>
                    <Button variant="outline" size="sm">
                        <Download class="size-4 mr-2" /> Download PDF
                    </Button>
                </div>
            </div>

            <!-- Student Information -->
            <AppDataCard title="Student Information" icon="user" class="shadow-sm">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-y-5 gap-x-6 text-sm">
                    <div class="space-y-1">
                        <p class="text-xs font-medium text-muted-foreground">Student's Name</p>
                        <p class="font-semibold text-foreground">{{ student.name }}</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-xs font-medium text-muted-foreground">Matric Number</p>
                        <p class="font-semibold text-foreground">{{ student.matricNo }}</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-xs font-medium text-muted-foreground">IC / Passport Number</p>
                        <p class="font-semibold text-foreground">{{ student.icPassport }}</p>
                    </div>
                    <div class="space-y-1 sm:col-span-2 lg:col-span-2">
                        <p class="text-xs font-medium text-muted-foreground">Address</p>
                        <p class="font-semibold text-foreground">{{ student.address }}</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-xs font-medium text-muted-foreground">Phone Number</p>
                        <p class="font-semibold text-foreground">{{ student.phone }}</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-xs font-medium text-muted-foreground">Sponsor</p>
                        <p class="font-semibold text-foreground">{{ student.sponsor }}</p>
                    </div>
                    <div class="space-y-1 sm:col-span-2 lg:col-span-3">
                        <p class="text-xs font-medium text-muted-foreground">Programme</p>
                        <p class="font-semibold text-foreground">{{ student.programme }}</p>
                    </div>
                </div>
            </AppDataCard>

            <!-- Statement by Semester -->
            <AppDataCard title="Statement by Semester" icon="credit-card" class="shadow-sm">
                <Table>
                    <TableHeader>
                        <TableRow class="bg-muted/50">
                            <TableHead class="font-bold uppercase text-xs tracking-wider">Semester / Session</TableHead>
                            <TableHead class="text-right font-bold uppercase text-xs tracking-wider">Debit (MYR)</TableHead>
                            <TableHead class="text-right font-bold uppercase text-xs tracking-wider">Credit (MYR)</TableHead>
                            <TableHead class="text-right font-bold uppercase text-xs tracking-wider">Exemption (MYR)</TableHead>
                            <TableHead class="text-right font-bold uppercase text-xs tracking-wider">Balance (MYR)</TableHead>
                            <TableHead class="text-right font-bold uppercase text-xs tracking-wider">Action</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-for="sem in semesters" :key="sem.id" class="hover:bg-muted/30">
                            <TableCell class="font-medium">{{ sem.session }}</TableCell>
                            <TableCell class="text-right tabular-nums">{{ fmt(sem.rawDebit) }}</TableCell>
                            <TableCell class="text-right tabular-nums">{{ fmt(sem.rawCredit) }}</TableCell>
                            <TableCell class="text-right tabular-nums">{{ fmt(sem.rawExemption) }}</TableCell>
                            <TableCell class="text-right tabular-nums font-medium">
                                {{ fmt(sem.rawDebit - sem.rawCredit - sem.rawExemption) }}
                            </TableCell>
                            <TableCell class="text-right">
                                <Button variant="ghost" size="sm" @click="openDetails(sem)">
                                    Details
                                </Button>
                            </TableCell>
                        </TableRow>
                    </TableBody>
                    <tfoot>
                        <tr class="bg-muted/40 border-t-2 border-primary/20">
                            <td class="px-4 py-3 text-right font-bold uppercase text-xs tracking-wider">Total</td>
                            <td class="px-4 py-3 text-right font-bold tabular-nums">{{ fmt(totalDebit) }}</td>
                            <td class="px-4 py-3 text-right font-bold tabular-nums">{{ fmt(totalCredit) }}</td>
                            <td class="px-4 py-3 text-right font-bold tabular-nums">{{ fmt(totalExemption) }}</td>
                            <td
                                class="px-4 py-3 text-right font-bold tabular-nums"
                                :class="outstanding > 0 ? 'text-destructive' : 'text-emerald-600'"
                            >
                                {{ fmt(outstanding) }}
                            </td>
                            <td class="px-4 py-3"></td>
                        </tr>
                    </tfoot>
                </Table>
            </AppDataCard>
        </div>

        <!-- Slide-over: per-semester details -->
        <Sheet v-model:open="drawerOpen">
            <SheetContent side="right" class="w-full sm:max-w-2xl overflow-y-auto p-0">
                <template v-if="selectedSemester">
                    <SheetHeader class="px-6 pt-6 pb-4 border-b bg-muted/5">
                        <SheetTitle class="text-lg flex items-center gap-2">
                            <GraduationCap class="size-4 text-primary" />
                            Semester {{ selectedSemester.session }}
                        </SheetTitle>
                        <SheetDescription>
                            Itemized charges, payments, and exemptions for this semester.
                        </SheetDescription>
                    </SheetHeader>

                    <div class="p-6 space-y-6">
                        <!-- Per-semester totals -->
                        <div class="grid grid-cols-3 gap-3">
                            <div class="rounded-lg border bg-muted/5 p-3 space-y-1">
                                <p class="text-[10px] font-medium text-muted-foreground uppercase tracking-wider">Debit</p>
                                <p class="text-xl font-bold tabular-nums">{{ fmt(drawerTotals.debit) }}</p>
                            </div>
                            <div class="rounded-lg border bg-muted/5 p-3 space-y-1">
                                <p class="text-[10px] font-medium text-muted-foreground uppercase tracking-wider">Credit</p>
                                <p class="text-xl font-bold tabular-nums">{{ fmt(drawerTotals.credit) }}</p>
                            </div>
                            <div
                                class="rounded-lg border p-3 space-y-1"
                                :class="drawerTotals.net > 0 ? 'border-destructive/30 bg-destructive/[0.03]' : 'border-emerald-500/30 bg-emerald-500/[0.03]'"
                            >
                                <p class="text-[10px] font-medium text-muted-foreground uppercase tracking-wider">Net</p>
                                <p
                                    class="text-xl font-bold tabular-nums"
                                    :class="drawerTotals.net > 0 ? 'text-destructive' : 'text-emerald-600'"
                                >
                                    {{ fmt(drawerTotals.net) }}
                                </p>
                            </div>
                        </div>

                        <!-- Itemized transactions -->
                        <div>
                            <p class="text-xs font-medium text-muted-foreground uppercase tracking-wider mb-2">Transactions</p>
                            <Table>
                                <TableHeader>
                                    <TableRow>
                                        <TableHead>Date</TableHead>
                                        <TableHead>Description</TableHead>
                                        <TableHead>Type</TableHead>
                                        <TableHead class="text-right">Debit</TableHead>
                                        <TableHead class="text-right">Credit</TableHead>
                                    </TableRow>
                                </TableHeader>
                                <TableBody>
                                    <TableRow v-for="(it, idx) in selectedSemester.items" :key="idx">
                                        <TableCell class="whitespace-nowrap">{{ it.date }}</TableCell>
                                        <TableCell class="font-medium">{{ it.description }}</TableCell>
                                        <TableCell>
                                            <Badge
                                                :variant="it.credit > 0 ? 'outline' : 'secondary'"
                                                :class="it.credit > 0 ? 'text-emerald-600 border-emerald-600/30' : ''"
                                            >
                                                {{ it.type }}
                                            </Badge>
                                        </TableCell>
                                        <TableCell class="text-right tabular-nums">
                                            <span v-if="it.debit > 0">{{ fmt(it.debit) }}</span>
                                            <span v-else class="text-muted-foreground">—</span>
                                        </TableCell>
                                        <TableCell class="text-right tabular-nums">
                                            <span v-if="it.credit > 0" class="text-emerald-600 font-medium">{{ fmt(it.credit) }}</span>
                                            <span v-else class="text-muted-foreground">—</span>
                                        </TableCell>
                                    </TableRow>
                                </TableBody>
                                <tfoot>
                                    <tr class="border-t-2 bg-muted/30">
                                        <td colspan="3" class="px-4 py-2 text-right font-bold uppercase text-xs tracking-wider">Total</td>
                                        <td class="px-4 py-2 text-right font-bold tabular-nums">{{ fmt(drawerTotals.debit) }}</td>
                                        <td class="px-4 py-2 text-right font-bold tabular-nums text-emerald-600">{{ fmt(drawerTotals.credit) }}</td>
                                    </tr>
                                </tfoot>
                            </Table>
                        </div>

                        <Separator />

                        <!-- Pay Now for this semester if net > 0 -->
                        <div v-if="drawerTotals.net > 0" class="flex items-center justify-between rounded-lg border-2 border-destructive/30 bg-destructive/[0.02] p-4">
                            <div>
                                <p class="font-semibold text-destructive">Outstanding for this semester</p>
                                <p class="text-sm text-muted-foreground">RM {{ fmt(drawerTotals.net) }} due.</p>
                            </div>
                            <Button @click="handlePayNow(selectedSemester)">
                                <CreditCard class="size-4 mr-2" /> Pay Now
                            </Button>
                        </div>
                    </div>
                </template>
            </SheetContent>
        </Sheet>
    </StudentLayout>
</template>
