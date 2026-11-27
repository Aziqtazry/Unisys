<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import {
    Plus,
    Search,
    Wallet,
    TrendingUp,
    AlertCircle,
    CheckCircle2,
    Trash2,
    Loader2,
    CreditCard,
} from '@lucide/vue';
import HepaLayout from '../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Badge } from '@/Shared/Components/ui/badge';
import { Button } from '@/Shared/Components/ui/button';
import { Card, CardContent, CardHeader } from '@/Shared/Components/ui/card';
import { Input } from '@/Shared/Components/ui/input';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/Shared/Components/ui/select';
import {
    Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle,
} from '@/Shared/Components/ui/dialog';
import { Label } from '@/Shared/Components/ui/label';
import { Textarea } from '@/Shared/Components/ui/textarea';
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
    ref_no: string | null;
    transaction_id: string | null;
    paid_at: string | null;
    created_at: string;
}

const props = defineProps<{
    payables: Payable[];
    stats: {
        total: number;
        unpaid: number;
        pending: number;
        paid: number;
        totalCollected: string;
    };
    categories: string[];
    filters: { search: string; category: string; status: string };
}>();

const fmt = (n: number | string) =>
    new Intl.NumberFormat('en-MY', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(Number(n));

// ---- Filters ----
const search = ref(props.filters.search || '');
const categoryFilter = ref(props.filters.category || 'all');
const statusFilter = ref(props.filters.status || 'all');

const applyFilters = () => {
    router.get('/eacademic/hepa/payables', {
        search: search.value || undefined,
        category: categoryFilter.value !== 'all' ? categoryFilter.value : undefined,
        status: statusFilter.value !== 'all' ? statusFilter.value : undefined,
    }, { preserveScroll: true, preserveState: true });
};

// ---- Create Dialog ----
const createOpen = ref(false);
const creating = ref(false);
const form = ref({
    matric_no: '',
    student_name: '',
    category: 'Summon',
    title: '',
    description: '',
    amount: '',
});

// ---- Student name auto-lookup ----
const lookingUp = ref(false);
let lookupTimer: ReturnType<typeof setTimeout> | null = null;

watch(() => form.value.matric_no, (matric) => {
    if (lookupTimer) clearTimeout(lookupTimer);
    if (!matric || matric.length < 3) {
        form.value.student_name = '';
        return;
    }
    lookingUp.value = true;
    lookupTimer = setTimeout(async () => {
        try {
            const resp = await fetch(`/eacademic/hepa/payables/student-lookup?matric_no=${encodeURIComponent(matric)}`);
            const data = await resp.json();
            if (data.found) {
                form.value.student_name = data.student_name;
            } else {
                form.value.student_name = '';
            }
        } catch {
            // keep whatever's in the field
        } finally {
            lookingUp.value = false;
        }
    }, 400);
});

const createPayable = () => {
    creating.value = true;
    router.post('/eacademic/hepa/payables', form.value, {
        preserveScroll: true,
        onSuccess: () => {
            createOpen.value = false;
            form.value = { matric_no: '', student_name: '', category: 'Summon', title: '', description: '', amount: '' };
        },
        onFinish: () => { creating.value = false; },
    });
};

// ---- Delete ----
const deleteId = ref<number | null>(null);
const deleteDialogOpen = ref(false);
const deleting = ref(false);

const confirmDelete = (p: Payable) => {
    deleteId.value = p.id;
    deleteDialogOpen.value = true;
};
const handleDelete = () => {
    if (!deleteId.value) return;
    deleting.value = true;
    router.delete(`/eacademic/hepa/payables/${deleteId.value}`, {
        preserveScroll: true,
        onFinish: () => { deleting.value = false; deleteId.value = null; deleteDialogOpen.value = false; },
    });
};

// ---- Status config ----
const statusConfig: Record<string, { label: string; variant: string }> = {
    unpaid:    { label: 'Unpaid',    variant: 'destructive' },
    pending:   { label: 'Pending',   variant: 'warning' },
    paid:      { label: 'Paid',      variant: 'success' },
    failed:    { label: 'Failed',    variant: 'destructive' },
    cancelled: { label: 'Cancelled', variant: 'muted' },
};

const overviewStats = computed(() => [
    { label: 'Total Items', value: props.stats.total, icon: Wallet, tone: 'text-blue-600' },
    { label: 'Unpaid', value: props.stats.unpaid, icon: AlertCircle, tone: 'text-red-600' },
    { label: 'Pending', value: props.stats.pending, icon: Loader2, tone: 'text-amber-600' },
    { label: 'Paid', value: props.stats.paid, icon: CheckCircle2, tone: 'text-emerald-600' },
    { label: 'Collected', value: 'RM ' + fmt(props.stats.totalCollected), icon: TrendingUp, tone: 'text-emerald-600' },
]);
</script>

<template>
    <Head title="Payables" />
    <HepaLayout title="Student Payables" eyebrow="Student Finance">
        <!-- Stat Cards -->
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5 mb-4">
            <Card v-for="stat in overviewStats" :key="stat.label" class="shadow-sm">
                <CardHeader class="flex flex-row items-center justify-between pb-2">
                    <p class="text-sm font-medium text-muted-foreground">{{ stat.label }}</p>
                    <div class="flex items-center justify-center rounded-md bg-muted p-1.5">
                        <component :is="stat.icon" class="size-4 text-muted-foreground" />
                    </div>
                </CardHeader>
                <CardContent>
                    <p class="text-xl font-bold tracking-tight">{{ stat.value }}</p>
                </CardContent>
            </Card>
        </div>

        <!-- Toolbar -->
        <div class="mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <div class="relative w-full sm:w-64">
                    <Search class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                    <Input v-model="search" class="pl-9 h-9 bg-muted border-none" placeholder="Search matric no, name..." @keydown.enter="applyFilters" />
                </div>
                <Select v-model="categoryFilter" @update:model-value="applyFilters">
                    <SelectTrigger class="w-[140px] h-9">
                        <SelectValue placeholder="Category" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all">All Categories</SelectItem>
                        <SelectItem v-for="c in categories" :key="c" :value="c">{{ c }}</SelectItem>
                    </SelectContent>
                </Select>
                <Select v-model="statusFilter" @update:model-value="applyFilters">
                    <SelectTrigger class="w-[120px] h-9">
                        <SelectValue placeholder="Status" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all">All Status</SelectItem>
                        <SelectItem value="unpaid">Unpaid</SelectItem>
                        <SelectItem value="pending">Pending</SelectItem>
                        <SelectItem value="paid">Paid</SelectItem>
                        <SelectItem value="failed">Failed</SelectItem>
                    </SelectContent>
                </Select>
            </div>
            <Button size="sm" class="gap-2" @click="createOpen = true">
                <Plus class="size-4" /> Add Payable
            </Button>
        </div>

        <!-- Payables Table -->
        <AppDataCard title="Payable Items" icon="credit-card" variant="section">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Date</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Matric No</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Student</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Category</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Description</th>
                            <th class="pb-2 pt-1 text-right font-medium text-muted-foreground">Amount</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Status</th>
                            <th class="pb-2 pt-1 text-right font-medium text-muted-foreground">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="p in payables" :key="p.id" class="border-b last:border-0 hover:bg-muted/30">
                            <td class="py-3 text-xs text-muted-foreground whitespace-nowrap">
                                {{ new Date(p.created_at).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }) }}
                            </td>
                            <td class="py-3 font-mono text-xs">{{ p.matric_no }}</td>
                            <td class="py-3 font-medium">{{ p.student_name }}</td>
                            <td class="py-3"><Badge variant="outline" class="text-[10px]">{{ p.category }}</Badge></td>
                            <td class="py-3">
                                <p class="font-medium">{{ p.title }}</p>
                                <p v-if="p.ref_no" class="text-xs text-muted-foreground/70 font-mono">Ref: {{ p.ref_no }}</p>
                            </td>
                            <td class="py-3 text-right tabular-nums font-medium">RM {{ fmt(p.amount) }}</td>
                            <td class="py-3">
                                <Badge :variant="statusConfig[p.status]?.variant" class="text-[10px]">
                                    {{ statusConfig[p.status]?.label || p.status }}
                                </Badge>
                            </td>
                            <td class="py-3 text-right">
                                <Button
                                    variant="ghost"
                                    size="icon"
                                    class="size-8 text-muted-foreground hover:text-destructive hover:bg-destructive/10"
                                    title="Delete"
                                    @click="confirmDelete(p)"
                                >
                                    <Trash2 class="size-3.5" />
                                </Button>
                            </td>
                        </tr>
                        <tr v-if="payables.length === 0">
                            <td colspan="8" class="py-12 text-center text-muted-foreground">
                                <CreditCard class="size-8 mx-auto mb-2 opacity-50" />
                                No payable items found.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppDataCard>

        <!-- Create Payable Dialog -->
        <Dialog v-model:open="createOpen">
            <DialogContent class="sm:max-w-lg">
                <DialogHeader>
                    <DialogTitle>Add Payable Item</DialogTitle>
                    <DialogDescription>Create a new payable charge for a student. They will see it in their account immediately.</DialogDescription>
                </DialogHeader>
                <div class="space-y-4 py-2">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <Label>Matric Number</Label>
                            <Input v-model="form.matric_no" placeholder="e.g. DEMO-001" />
                        </div>
                        <div class="space-y-1.5">
                            <Label>Student Name</Label>
                            <div class="relative">
                                <Input v-model="form.student_name" :placeholder="lookingUp ? 'Looking up...' : 'Full name'" :disabled="lookingUp" />
                                <Loader2 v-if="lookingUp" class="absolute right-3 top-1/2 -translate-y-1/2 size-3.5 animate-spin text-muted-foreground" />
                            </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <Label>Category</Label>
                            <Select v-model="form.category">
                                <SelectTrigger><SelectValue /></SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="c in categories" :key="c" :value="c">{{ c }}</SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                        <div class="space-y-1.5">
                            <Label>Amount (RM)</Label>
                            <Input v-model="form.amount" type="number" step="0.01" placeholder="0.00" />
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        <Label>Title</Label>
                        <Input v-model="form.title" placeholder="e.g. Saman Paparan Lampu 16/03/2026" />
                    </div>
                    <div class="space-y-1.5">
                        <Label>Description (Optional)</Label>
                        <Textarea v-model="form.description" placeholder="Additional details about this charge..." class="resize-none" rows="2" />
                    </div>
                </div>
                <DialogFooter>
                    <Button variant="outline" @click="createOpen = false">Cancel</Button>
                    <Button :disabled="creating || !form.matric_no || !form.student_name || !form.title || !form.amount" @click="createPayable">
                        <Loader2 v-if="creating" class="size-4 mr-2 animate-spin" />
                        <Plus v-else class="size-4 mr-2" />
                        Create Payable
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>

        <!-- Delete Confirmation -->
        <Dialog v-model:open="deleteDialogOpen">
            <DialogContent class="sm:max-w-sm">
                <DialogHeader>
                    <DialogTitle>Delete Payable Item</DialogTitle>
                    <DialogDescription>Are you sure? This action cannot be undone.</DialogDescription>
                </DialogHeader>
                <DialogFooter>
                    <Button variant="outline" @click="deleteDialogOpen = false">Cancel</Button>
                    <Button variant="destructive" :disabled="deleting" @click="handleDelete">
                        <Loader2 v-if="deleting" class="size-4 mr-2 animate-spin" />
                        <Trash2 v-else class="size-4 mr-2" />
                        Delete
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </HepaLayout>
</template>
