<script setup lang="ts">
import { ref, computed } from 'vue';
import { Plus, Pencil, Trash2, Search } from '@lucide/vue';
import AppDataCard from '@/Shared/Components/AppDataCard.vue';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';
import { Label } from '@/Shared/Components/ui/label';
import { Badge } from '@/Shared/Components/ui/badge';
import { Switch } from '@/Shared/Components/ui/switch';
import {
    Table, TableBody, TableCell, TableHead, TableHeader, TableRow,
} from '@/Shared/Components/ui/table';
import {
    Dialog, DialogContent, DialogDescription, DialogFooter,
    DialogHeader, DialogTitle,
} from '@/Shared/Components/ui/dialog';

type EntitlementTier = {
    id: number;
    fromYear: number;
    toYear: number | null;
    days: number;
};

type AnnualLeaveEntitlement = {
    id: number;
    jobGrade: string;
    gradeName: string;
    tiers: EntitlementTier[];
    carryForwardMax: number;
    carryForwardExpiryMonths: number;
    prorated: boolean;
};

let tierSeq = 100;

const entitlements = ref<AnnualLeaveEntitlement[]>([
    {
        id: 1, jobGrade: 'N54', gradeName: 'Professor',
        tiers: [
            { id: 1, fromYear: 0, toYear: 2, days: 20 },
            { id: 2, fromYear: 2, toYear: 5, days: 25 },
            { id: 3, fromYear: 5, toYear: null, days: 30 },
        ],
        carryForwardMax: 10, carryForwardExpiryMonths: 3, prorated: true,
    },
    {
        id: 2, jobGrade: 'N44', gradeName: 'Senior Lecturer',
        tiers: [
            { id: 4, fromYear: 0, toYear: 2, days: 18 },
            { id: 5, fromYear: 2, toYear: 5, days: 22 },
            { id: 6, fromYear: 5, toYear: null, days: 26 },
        ],
        carryForwardMax: 8, carryForwardExpiryMonths: 3, prorated: true,
    },
    {
        id: 3, jobGrade: 'N41', gradeName: 'Lecturer',
        tiers: [
            { id: 7, fromYear: 0, toYear: 2, days: 14 },
            { id: 8, fromYear: 2, toYear: null, days: 18 },
        ],
        carryForwardMax: 5, carryForwardExpiryMonths: 3, prorated: true,
    },
    {
        id: 4, jobGrade: 'A28', gradeName: 'Senior Executive',
        tiers: [
            { id: 9, fromYear: 0, toYear: 5, days: 14 },
            { id: 10, fromYear: 5, toYear: null, days: 18 },
        ],
        carryForwardMax: 5, carryForwardExpiryMonths: 3, prorated: true,
    },
    {
        id: 5, jobGrade: 'S14', gradeName: 'Support Staff',
        tiers: [
            { id: 11, fromYear: 0, toYear: 2, days: 10 },
            { id: 12, fromYear: 2, toYear: 5, days: 12 },
            { id: 13, fromYear: 5, toYear: null, days: 16 },
        ],
        carryForwardMax: 3, carryForwardExpiryMonths: 3, prorated: true,
    },
]);

const searchQuery = ref('');

const filteredEntitlements = computed(() => {
    return entitlements.value.filter((e) =>
        e.jobGrade.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
        e.gradeName.toLowerCase().includes(searchQuery.value.toLowerCase()),
    );
});

const dialogOpen = ref(false);
const editingEntitlement = ref<AnnualLeaveEntitlement | null>(null);
const formData = ref({
    jobGrade: '', gradeName: '',
    tiers: [] as EntitlementTier[],
    carryForwardMax: 5, carryForwardExpiryMonths: 3, prorated: true,
});

function tierLabel(tier: EntitlementTier): string {
    const to = tier.toYear === null ? '+' : `–${tier.toYear}`;
    return `${tier.fromYear}${to} yrs: ${tier.days}d`;
}

function openAddDialog() {
    editingEntitlement.value = null;
    formData.value = {
        jobGrade: '', gradeName: '',
        tiers: [{ id: ++tierSeq, fromYear: 0, toYear: null, days: 12 }],
        carryForwardMax: 5, carryForwardExpiryMonths: 3, prorated: true,
    };
    dialogOpen.value = true;
}

function openEditDialog(entitlement: AnnualLeaveEntitlement) {
    editingEntitlement.value = entitlement;
    formData.value = {
        jobGrade: entitlement.jobGrade,
        gradeName: entitlement.gradeName,
        tiers: entitlement.tiers.map(t => ({ ...t })),
        carryForwardMax: entitlement.carryForwardMax,
        carryForwardExpiryMonths: entitlement.carryForwardExpiryMonths,
        prorated: entitlement.prorated,
    };
    dialogOpen.value = true;
}

function addTier() {
    const last = formData.value.tiers[formData.value.tiers.length - 1];
    formData.value.tiers.push({
        id: ++tierSeq,
        fromYear: last ? (last.toYear ?? last.fromYear + 1) : 0,
        toYear: null,
        days: last ? last.days + 2 : 12,
    });
}

function removeTier(index: number) {
    formData.value.tiers.splice(index, 1);
}

function saveEntitlement() {
    const payload = {
        jobGrade: formData.value.jobGrade,
        gradeName: formData.value.gradeName,
        tiers: formData.value.tiers,
        carryForwardMax: formData.value.carryForwardMax,
        carryForwardExpiryMonths: formData.value.carryForwardExpiryMonths,
        prorated: formData.value.prorated,
    };
    if (editingEntitlement.value) {
        const idx = entitlements.value.findIndex(e => e.id === editingEntitlement.value!.id);
        if (idx !== -1) entitlements.value[idx] = { id: editingEntitlement.value.id, ...payload };
    } else {
        const newId = Math.max(0, ...entitlements.value.map(e => e.id)) + 1;
        entitlements.value.push({ id: newId, ...payload });
    }
    dialogOpen.value = false;
}

function deleteEntitlement(entitlement: AnnualLeaveEntitlement) {
    entitlements.value = entitlements.value.filter(e => e.id !== entitlement.id);
}
</script>

<template>
    <div class="mt-2">
        <div class="flex items-center justify-between gap-3 mb-3">
            <div class="flex-1">
                <div class="flex flex-wrap items-center gap-3 border-b p-4">
                    <div class="relative flex-1 min-w-[200px]">
                        <Search class="absolute left-3 top-1/2 -translate-y-1/2 size-4 text-muted-foreground" />
                        <Input v-model="searchQuery" placeholder="Search by job grade..." class="pl-9" />
                    </div>
                </div>
            </div>
            <Button @click="openAddDialog">
                <Plus class="size-4" />
                Add Entitlement
            </Button>
        </div>

        <AppDataCard title="Entitlement by Job Grade" icon="calendar" variant="section">
            <template #actions>
                <Badge variant="muted">{{ filteredEntitlements.length }} of {{ entitlements.length }}</Badge>
            </template>

            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Job Grade</TableHead>
                        <TableHead>Entitlement Tiers (service years)</TableHead>
                        <TableHead>Carry Forward</TableHead>
                        <TableHead>Prorated</TableHead>
                        <TableHead class="text-right">Actions</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="entitlement in filteredEntitlements" :key="entitlement.id">
                        <TableCell>
                            <span class="font-mono font-semibold">{{ entitlement.jobGrade }}</span>
                            <span class="ml-2 text-sm text-muted-foreground">{{ entitlement.gradeName }}</span>
                        </TableCell>
                        <TableCell>
                            <div class="flex flex-wrap gap-1.5">
                                <Badge v-for="tier in entitlement.tiers" :key="tier.id" variant="secondary">
                                    {{ tierLabel(tier) }}
                                </Badge>
                            </div>
                        </TableCell>
                        <TableCell class="text-muted-foreground">
                            Max {{ entitlement.carryForwardMax }}d, expires in {{ entitlement.carryForwardExpiryMonths }} mo
                        </TableCell>
                        <TableCell>
                            <Badge :variant="entitlement.prorated ? 'default' : 'secondary'">
                                {{ entitlement.prorated ? 'Yes' : 'No' }}
                            </Badge>
                        </TableCell>
                        <TableCell class="text-right">
                            <div class="flex justify-end gap-1">
                                <Button variant="ghost" size="icon-sm" title="Edit entitlement" @click="openEditDialog(entitlement)">
                                    <Pencil class="size-4" />
                                </Button>
                                <Button variant="ghost" size="icon-sm" title="Delete entitlement" @click="deleteEntitlement(entitlement)">
                                    <Trash2 class="size-4 text-destructive" />
                                </Button>
                            </div>
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="filteredEntitlements.length === 0">
                        <TableCell colspan="5" class="text-center text-muted-foreground py-8">
                            No entitlements found.
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </AppDataCard>

        <Dialog v-model:open="dialogOpen">
            <DialogContent class="max-w-2xl">
                <DialogHeader>
                    <DialogTitle>{{ editingEntitlement ? 'Edit Entitlement' : 'Add Entitlement' }}</DialogTitle>
                    <DialogDescription>Define how many annual leave days staff earn at each service-year band.</DialogDescription>
                </DialogHeader>
                <div class="space-y-4 py-2">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <Label for="al-grade">Job Grade</Label>
                            <Input id="al-grade" v-model="formData.jobGrade" placeholder="e.g. N44" />
                        </div>
                        <div class="space-y-2">
                            <Label for="al-name">Grade Name</Label>
                            <Input id="al-name" v-model="formData.gradeName" placeholder="e.g. Senior Lecturer" />
                        </div>
                    </div>

                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <Label>Entitlement Tiers</Label>
                            <Button variant="outline" size="sm" @click="addTier">
                                <Plus class="size-3.5" /> Add Tier
                            </Button>
                        </div>
                        <div class="space-y-2">
                            <div v-for="(tier, index) in formData.tiers" :key="tier.id"
                                class="grid grid-cols-[1fr_1fr_1fr_auto] items-end gap-3 rounded-lg border p-3">
                                <div class="space-y-1">
                                    <Label class="text-xs">From year</Label>
                                    <Input v-model.number="tier.fromYear" type="number" min="0" />
                                </div>
                                <div class="space-y-1">
                                    <Label class="text-xs">To year (blank = open)</Label>
                                    <Input type="number" min="0"
                                        :model-value="tier.toYear ?? ''"
                                        @update:model-value="tier.toYear = $event === '' || $event === null ? null : Number($event)" />
                                </div>
                                <div class="space-y-1">
                                    <Label class="text-xs">Days / year</Label>
                                    <Input v-model.number="tier.days" type="number" min="0" />
                                </div>
                                <Button variant="ghost" size="icon-sm" title="Remove tier"
                                    :disabled="formData.tiers.length <= 1" @click="removeTier(index)">
                                    <Trash2 class="size-4 text-destructive" />
                                </Button>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <Label for="al-cf">Carry Forward Max (days)</Label>
                            <Input id="al-cf" v-model.number="formData.carryForwardMax" type="number" min="0" />
                        </div>
                        <div class="space-y-2">
                            <Label for="al-cfx">Carry Forward Expires After (months)</Label>
                            <Input id="al-cfx" v-model.number="formData.carryForwardExpiryMonths" type="number" min="0" />
                        </div>
                    </div>
                    <div class="flex items-center justify-between rounded-lg border p-3">
                        <div>
                            <Label for="al-prorated">Prorated for New Joiners</Label>
                            <p class="text-xs text-muted-foreground">First-year entitlement scales with join month.</p>
                        </div>
                        <Switch id="al-prorated" :model-value="formData.prorated" @update:model-value="formData.prorated = $event" />
                    </div>
                </div>
                <DialogFooter>
                    <Button variant="outline" @click="dialogOpen = false">Cancel</Button>
                    <Button @click="saveEntitlement" :disabled="!formData.jobGrade || !formData.gradeName || formData.tiers.length === 0">
                        {{ editingEntitlement ? 'Update' : 'Add' }}
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </div>
</template>
