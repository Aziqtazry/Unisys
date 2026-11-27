<script setup lang="ts">
import { ref, computed } from 'vue';
import { Plus, Pencil, Trash2, Search } from '@lucide/vue';
import AppDataCard from '@/Shared/Components/AppDataCard.vue';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';
import { Label } from '@/Shared/Components/ui/label';
import { Badge } from '@/Shared/Components/ui/badge';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/Shared/Components/ui/select';
import { Switch } from '@/Shared/Components/ui/switch';
import {
    Table, TableBody, TableCell, TableHead, TableHeader, TableRow,
} from '@/Shared/Components/ui/table';
import {
    Dialog, DialogContent, DialogDescription, DialogFooter,
    DialogHeader, DialogTitle,
} from '@/Shared/Components/ui/dialog';

type Hospital = {
    id: number;
    name: string;
    address1: string;
    address2: string;
    postcode: string;
    state: string;
    allowGL: boolean;
    active: boolean;
};

const hospitals = ref<Hospital[]>([
    { id: 1, name: 'KPJ Specialist Hospital', address1: 'No. 41, Jalan Ipoh', address2: '', postcode: '51200', state: 'Kuala Lumpur', allowGL: true, active: true },
    { id: 2, name: 'Klinik Seri Maju', address1: '12, Jalan Maju', address2: 'Taman Sentosa', postcode: '53100', state: 'Selangor', allowGL: true, active: true },
    { id: 3, name: 'Hospital Sultanah Aminah', address1: 'Persiaran Abu Bakar', address2: '', postcode: '80100', state: 'Johor', allowGL: false, active: true },
    { id: 4, name: 'Klinik Mediviron', address1: 'Lot 5, Jalan merdeka', address2: '', postcode: '43000', state: 'Selangor', allowGL: true, active: false },
    { id: 5, name: 'Columbia Asia Hospital', address1: 'Lot 3, Jalan Teknologi', address2: 'Kota Damansara', postcode: '47810', state: 'Selangor', allowGL: true, active: true },
]);

const searchQuery = ref('');
const stateFilter = ref('all');
const glFilter = ref<'all' | 'yes' | 'no'>('all');

const states = computed(() => [...new Set(hospitals.value.map(h => h.state))].sort());

const filteredHospitals = computed(() => {
    return hospitals.value.filter((h) => {
        const matchesSearch = h.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            h.address1.toLowerCase().includes(searchQuery.value.toLowerCase());
        const matchesState = stateFilter.value === 'all' || h.state === stateFilter.value;
        const matchesGL = glFilter.value === 'all' ||
            (glFilter.value === 'yes' && h.allowGL) ||
            (glFilter.value === 'no' && !h.allowGL);
        return matchesSearch && matchesState && matchesGL;
    });
});

const dialogOpen = ref(false);
const editingHospital = ref<Hospital | null>(null);
const formData = ref({
    name: '', address1: '', address2: '', postcode: '', state: 'Kuala Lumpur', allowGL: true, active: true,
});

function openAddDialog() {
    editingHospital.value = null;
    formData.value = { name: '', address1: '', address2: '', postcode: '', state: 'Kuala Lumpur', allowGL: true, active: true };
    dialogOpen.value = true;
}

function openEditDialog(hospital: Hospital) {
    editingHospital.value = hospital;
    formData.value = { ...hospital };
    dialogOpen.value = true;
}

function saveHospital() {
    if (editingHospital.value) {
        const idx = hospitals.value.findIndex(h => h.id === editingHospital.value!.id);
        if (idx !== -1) hospitals.value[idx] = { ...editingHospital.value, ...formData.value };
    } else {
        const newId = Math.max(0, ...hospitals.value.map(h => h.id)) + 1;
        hospitals.value.push({ id: newId, ...formData.value });
    }
    dialogOpen.value = false;
}

function deleteHospital(hospital: Hospital) {
    hospitals.value = hospitals.value.filter(h => h.id !== hospital.id);
}
</script>

<template>
    <div class="mt-2">
        <div class="flex items-center justify-between gap-3 mb-3">
            <div class="flex-1">
                <div class="flex flex-wrap items-center gap-3 border-b p-4">
                    <div class="relative flex-1 min-w-[200px]">
                        <Search class="absolute left-3 top-1/2 -translate-y-1/2 size-4 text-muted-foreground" />
                        <Input v-model="searchQuery" placeholder="Search by name or address..." class="pl-9" />
                    </div>
                    <Select v-model="stateFilter">
                        <SelectTrigger class="w-full">
                            <SelectValue placeholder="All states" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="all">All states</SelectItem>
                            <SelectItem v-for="state in states" :key="state" :value="state">{{ state }}</SelectItem>
                        </SelectContent>
                    </Select>
                    <Select v-model="glFilter">
                        <SelectTrigger class="w-full">
                            <SelectValue placeholder="All GL status" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="all">All GL status</SelectItem>
                            <SelectItem value="yes">GL allowed</SelectItem>
                            <SelectItem value="no">GL not allowed</SelectItem>
                        </SelectContent>
                    </Select>
                </div>
            </div>
            <Button @click="openAddDialog">
                <Plus class="size-4" />
                Add Hospital / Clinic
            </Button>
        </div>

        <AppDataCard title="Hospital / Clinic Records" icon="briefcase" variant="section">
            <template #actions>
                <Badge variant="muted">{{ filteredHospitals.length }} of {{ hospitals.length }}</Badge>
            </template>

            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Name</TableHead>
                        <TableHead>Address</TableHead>
                        <TableHead>Postcode</TableHead>
                        <TableHead>State</TableHead>
                        <TableHead>GL</TableHead>
                        <TableHead>Status</TableHead>
                        <TableHead class="text-right">Actions</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="hospital in filteredHospitals" :key="hospital.id">
                        <TableCell class="font-semibold">{{ hospital.name }}</TableCell>
                        <TableCell class="text-muted-foreground">
                            {{ hospital.address1 }}<span v-if="hospital.address2">, {{ hospital.address2 }}</span>
                        </TableCell>
                        <TableCell class="text-muted-foreground">{{ hospital.postcode }}</TableCell>
                        <TableCell class="text-muted-foreground">{{ hospital.state }}</TableCell>
                        <TableCell>
                            <Badge :variant="hospital.allowGL ? 'default' : 'secondary'">
                                {{ hospital.allowGL ? 'GL allowed' : 'No GL' }}
                            </Badge>
                        </TableCell>
                        <TableCell>
                            <Badge :variant="hospital.active ? 'default' : 'secondary'">
                                {{ hospital.active ? 'Active' : 'Inactive' }}
                            </Badge>
                        </TableCell>
                        <TableCell class="text-right">
                            <div class="flex justify-end gap-1">
                                <Button variant="ghost" size="icon-sm" @click="openEditDialog(hospital)">
                                    <Pencil class="size-4" />
                                </Button>
                                <Button variant="ghost" size="icon-sm" @click="deleteHospital(hospital)">
                                    <Trash2 class="size-4 text-destructive" />
                                </Button>
                            </div>
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="filteredHospitals.length === 0">
                        <TableCell colspan="7" class="text-center text-muted-foreground py-8">
                            No hospitals or clinics found.
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </AppDataCard>

        <Dialog v-model:open="dialogOpen">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>{{ editingHospital ? 'Edit Hospital / Clinic' : 'Add Hospital / Clinic' }}</DialogTitle>
                    <DialogDescription>Approved medical providers for employee medical claims and guarantee letters.</DialogDescription>
                </DialogHeader>
                <div class="space-y-4 py-2">
                    <div class="space-y-2">
                        <Label for="hp-name">Name</Label>
                        <Input id="hp-name" v-model="formData.name" placeholder="e.g. KPJ Specialist Hospital" />
                    </div>
                    <div class="space-y-2">
                        <Label for="hp-addr1">Address Line 1</Label>
                        <Input id="hp-addr1" v-model="formData.address1" placeholder="No. 41, Jalan Ipoh" />
                    </div>
                    <div class="space-y-2">
                        <Label for="hp-addr2">Address Line 2 (optional)</Label>
                        <Input id="hp-addr2" v-model="formData.address2" placeholder="Taman Sentosa" />
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <Label for="hp-postcode">Postcode</Label>
                            <Input id="hp-postcode" v-model="formData.postcode" placeholder="51200" />
                        </div>
                        <div class="space-y-2">
                            <Label for="hp-state">State</Label>
                            <Select v-model="formData.state">
                                <SelectTrigger class="w-full">
                                    <SelectValue placeholder="Select state" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="Kuala Lumpur">Kuala Lumpur</SelectItem>
                                    <SelectItem value="Selangor">Selangor</SelectItem>
                                    <SelectItem value="Johor">Johor</SelectItem>
                                    <SelectItem value="Penang">Penang</SelectItem>
                                    <SelectItem value="Sabah">Sabah</SelectItem>
                                    <SelectItem value="Sarawak">Sarawak</SelectItem>
                                    <SelectItem value="Negeri Sembilan">Negeri Sembilan</SelectItem>
                                    <SelectItem value="Perak">Perak</SelectItem>
                                    <SelectItem value="Pahang">Pahang</SelectItem>
                                    <SelectItem value="Terengganu">Terengganu</SelectItem>
                                    <SelectItem value="Kelantan">Kelantan</SelectItem>
                                    <SelectItem value="Kedah">Kedah</SelectItem>
                                    <SelectItem value="Perlis">Perlis</SelectItem>
                                    <SelectItem value="Melaka">Melaka</SelectItem>
                                    <SelectItem value="Putrajaya">Putrajaya</SelectItem>
                                    <SelectItem value="Labuan">Labuan</SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                    </div>
                    <div class="flex items-center justify-between rounded-lg border p-3">
                        <div>
                            <Label for="hp-gl">Allow Guarantee Letter (GL)</Label>
                            <p class="text-xs text-muted-foreground">Allows employees to apply medical claim as GL at this provider.</p>
                        </div>
                        <Switch id="hp-gl" :model-value="formData.allowGL" @update:model-value="formData.allowGL = $event" />
                    </div>
                    <div class="flex items-center justify-between rounded-lg border p-3">
                        <div>
                            <Label for="hp-active">Active</Label>
                            <p class="text-xs text-muted-foreground">Inactive hospitals won't appear in medical claim forms.</p>
                        </div>
                        <Switch id="hp-active" :model-value="formData.active" @update:model-value="formData.active = $event" />
                    </div>
                </div>
                <DialogFooter>
                    <Button variant="outline" @click="dialogOpen = false">Cancel</Button>
                    <Button @click="saveHospital" :disabled="!formData.name">{{ editingHospital ? 'Update' : 'Add' }}</Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </div>
</template>
