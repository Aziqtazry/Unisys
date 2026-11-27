<script setup lang="ts">
import { Banknote, Search } from '@lucide/vue';
import HepaLayout from '../../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';

const baitulmal = [
    { name: 'Nurul Aisyah Binti Hassan', matricNo: '2022101101', block: 'Block A', room: 'A-201', aidType: 'Emergency Allowance', amount: 500 },
    { name: 'Aminah binti Rahman', matricNo: '2022101104', block: 'Block B', room: 'B-112', aidType: 'Rent Subsidy', amount: 150 },
    { name: 'Ahmad Zaki bin Yusof', matricNo: '2022101105', block: 'Block C', room: 'C-304', aidType: 'Meal Support', amount: 200 },
    { name: 'Fatimah Zohra Abdullah', matricNo: '2022101106', block: 'Block C', room: 'C-108', aidType: 'Emergency Allowance', amount: 300 },
    { name: 'Razif bin Ismail', matricNo: '2022101108', block: 'Block D', room: 'D-102', aidType: 'Transport Aid', amount: 100 },
];

const formatRM = (n: number) => `RM ${n.toLocaleString('en-MY')}`;
</script>

<template>
    <HepaLayout title="Baitulmal Report" eyebrow="Reporting">
        <div class="mb-4 flex items-center justify-between">
            <div class="relative w-64 sm:w-80">
                <Search class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                <Input class="pl-9 h-9 bg-muted border-none placeholder:text-muted-foreground" placeholder="Search recipients..." />
            </div>
            <Button size="sm" class="gap-2">
                <Banknote class="size-4" /> Export Report
            </Button>
        </div>

        <AppDataCard title="Baitulmal Assistance Records" icon="banknote" variant="section">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Student Name</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Matric No</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Block</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Room</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Aid Type</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Amount (RM)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="r in baitulmal" :key="r.matricNo" class="border-b last:border-0 group">
                            <td class="py-3 font-medium">{{ r.name }}</td>
                            <td class="py-3 font-mono text-xs">{{ r.matricNo }}</td>
                            <td class="py-3 text-muted-foreground">{{ r.block }}</td>
                            <td class="py-3 font-mono text-xs">{{ r.room }}</td>
                            <td class="py-3">{{ r.aidType }}</td>
                            <td class="py-3 font-semibold tabular-nums">{{ formatRM(r.amount) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppDataCard>
    </HepaLayout>
</template>
