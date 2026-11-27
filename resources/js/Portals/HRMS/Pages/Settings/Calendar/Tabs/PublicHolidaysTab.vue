<script setup lang="ts">
import { ref, computed } from 'vue';
import { Plus, Pencil, Trash2, Search, Calendar } from '@lucide/vue';
import AppDataCard from '@/Shared/Components/AppDataCard.vue';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';
import { Label } from '@/Shared/Components/ui/label';
import { Badge } from '@/Shared/Components/ui/badge';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/Shared/Components/ui/select';
import ModernDateField from '../../../../Components/ModernDateField.vue';
import {
    Table, TableBody, TableCell, TableHead, TableHeader, TableRow,
} from '@/Shared/Components/ui/table';
import {
    Dialog, DialogContent, DialogDescription, DialogFooter,
    DialogHeader, DialogTitle,
} from '@/Shared/Components/ui/dialog';

type Holiday = {
    id: number;
    name: string;
    date: string;
    state: string;
    year: number;
};

const currentYear = new Date().getFullYear();

const holidays = ref<Holiday[]>([
    { id: 1, name: "New Year's Day", date: `${currentYear}-01-01`, state: 'National', year: currentYear },
    { id: 2, name: 'Thaipusam', date: `${currentYear}-01-14`, state: 'Selangor', year: currentYear },
    { id: 3, name: 'Hari Raya Aidilfitri', date: `${currentYear}-03-31`, state: 'National', year: currentYear },
    { id: 4, name: 'Labour Day', date: `${currentYear}-05-01`, state: 'National', year: currentYear },
    { id: 5, name: 'Wesak Day', date: `${currentYear}-05-22`, state: 'National', year: currentYear },
    { id: 6, name: "Agong's Birthday", date: `${currentYear}-06-02`, state: 'National', year: currentYear },
    { id: 7, name: 'Merdeka Day', date: `${currentYear}-08-31`, state: 'National', year: currentYear },
    { id: 8, name: 'Malaysia Day', date: `${currentYear}-09-16`, state: 'National', year: currentYear },
    { id: 9, name: 'Deepavali', date: `${currentYear}-10-20`, state: 'National', year: currentYear },
    { id: 10, name: 'Christmas Day', date: `${currentYear}-12-25`, state: 'National', year: currentYear },
]);

const searchQuery = ref('');
const yearFilter = ref<number | 'all'>('all');

const availableYears = computed(() => {
    const years = [...new Set(holidays.value.map(h => h.year))];
    return years.sort((a, b) => b - a);
});

const filteredHolidays = computed(() => {
    return holidays.value.filter((h) => {
        const matchesSearch = h.name.toLowerCase().includes(searchQuery.value.toLowerCase());
        const matchesYear = yearFilter.value === 'all' || h.year === yearFilter.value;
        return matchesSearch && matchesYear;
    }).sort((a, b) => a.date.localeCompare(b.date));
});

function formatDate(date: string): string {
    return new Date(date).toLocaleDateString('en-MY', { day: '2-digit', month: 'short', year: 'numeric' });
}

function getDayName(date: string): string {
    return new Date(date).toLocaleDateString('en-MY', { weekday: 'short' });
}

const dialogOpen = ref(false);
const editingHoliday = ref<Holiday | null>(null);
const formData = ref({ name: '', date: '', state: 'National' });

function openAddDialog() {
    editingHoliday.value = null;
    formData.value = { name: '', date: '', state: 'National' };
    dialogOpen.value = true;
}

function openEditDialog(holiday: Holiday) {
    editingHoliday.value = holiday;
    formData.value = { name: holiday.name, date: holiday.date, state: holiday.state };
    dialogOpen.value = true;
}

function saveHoliday() {
    const year = new Date(formData.value.date).getFullYear();
    if (editingHoliday.value) {
        const idx = holidays.value.findIndex(h => h.id === editingHoliday.value!.id);
        if (idx !== -1) holidays.value[idx] = { ...editingHoliday.value, ...formData.value, year };
    } else {
        const newId = Math.max(0, ...holidays.value.map(h => h.id)) + 1;
        holidays.value.push({ id: newId, ...formData.value, year });
    }
    dialogOpen.value = false;
}

function deleteHoliday(holiday: Holiday) {
    holidays.value = holidays.value.filter(h => h.id !== holiday.id);
}
</script>

<template>
    <div class="mt-2">
        <div class="flex items-center justify-between gap-3 mb-3">
            <div class="flex-1">
                <div class="flex flex-wrap items-center gap-3 border-b p-4">
                    <div class="relative flex-1 min-w-[200px]">
                        <Search class="absolute left-3 top-1/2 -translate-y-1/2 size-4 text-muted-foreground" />
                        <Input v-model="searchQuery" placeholder="Search holiday name..." class="pl-9" />
                    </div>
                    <Select v-model="yearFilter">
                        <SelectTrigger class="w-full">
                            <SelectValue placeholder="All years" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="all">All years</SelectItem>
                            <SelectItem v-for="year in availableYears" :key="year" :value="String(year)">{{ year }}</SelectItem>
                        </SelectContent>
                    </Select>
                </div>
            </div>
            <Button @click="openAddDialog">
                <Plus class="size-4" />
                Add Holiday
            </Button>
        </div>

        <AppDataCard title="Holiday Records" icon="calendar" variant="section">
            <template #actions>
                <Badge variant="muted">{{ filteredHolidays.length }} of {{ holidays.length }}</Badge>
            </template>

            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Holiday Name</TableHead>
                        <TableHead>Date</TableHead>
                        <TableHead>Day</TableHead>
                        <TableHead>Scope</TableHead>
                        <TableHead class="text-right">Actions</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="holiday in filteredHolidays" :key="holiday.id">
                        <TableCell class="font-semibold">{{ holiday.name }}</TableCell>
                        <TableCell>
                            <span class="inline-flex items-center gap-1.5">
                                <Calendar class="size-3.5 text-muted-foreground" />
                                {{ formatDate(holiday.date) }}
                            </span>
                        </TableCell>
                        <TableCell class="text-muted-foreground">{{ getDayName(holiday.date) }}</TableCell>
                        <TableCell>
                            <Badge :variant="holiday.state === 'National' ? 'default' : 'secondary'">
                                {{ holiday.state }}
                            </Badge>
                        </TableCell>
                        <TableCell class="text-right">
                            <div class="flex justify-end gap-1">
                                <Button variant="ghost" size="icon-sm" @click="openEditDialog(holiday)">
                                    <Pencil class="size-4" />
                                </Button>
                                <Button variant="ghost" size="icon-sm" @click="deleteHoliday(holiday)">
                                    <Trash2 class="size-4 text-destructive" />
                                </Button>
                            </div>
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="filteredHolidays.length === 0">
                        <TableCell colspan="5" class="text-center text-muted-foreground py-8">
                            No holidays found.
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </AppDataCard>

        <Dialog v-model:open="dialogOpen">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>{{ editingHoliday ? 'Edit Holiday' : 'Add Holiday' }}</DialogTitle>
                    <DialogDescription>Public holidays affect attendance, leave, and overtime calculations.</DialogDescription>
                </DialogHeader>
                <div class="space-y-4 py-2">
                    <div class="space-y-2">
                        <Label for="ph-name">Holiday Name</Label>
                        <Input id="ph-name" v-model="formData.name" placeholder="e.g. New Year's Day" />
                    </div>
                    <ModernDateField v-model="formData.date" label="Holiday Date" />
                    <div class="space-y-2">
                        <Label for="ph-state">Scope</Label>
                        <Select v-model="formData.state">
                            <SelectTrigger class="w-full">
                                <SelectValue placeholder="Select scope" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="National">National</SelectItem>
                                <SelectItem value="Selangor">Selangor</SelectItem>
                                <SelectItem value="Kuala Lumpur">Kuala Lumpur</SelectItem>
                                <SelectItem value="Johor">Johor</SelectItem>
                                <SelectItem value="Penang">Penang</SelectItem>
                                <SelectItem value="Sabah">Sabah</SelectItem>
                                <SelectItem value="Sarawak">Sarawak</SelectItem>
                            </SelectContent>
                        </Select>
                    </div>
                </div>
                <DialogFooter>
                    <Button variant="outline" @click="dialogOpen = false">Cancel</Button>
                    <Button @click="saveHoliday" :disabled="!formData.name || !formData.date">
                        {{ editingHoliday ? 'Update' : 'Add' }}
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </div>
</template>
