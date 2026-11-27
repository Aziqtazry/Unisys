<script setup lang="ts">
import { Search } from '@lucide/vue';
import HepaLayout from '../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Badge } from '@/Shared/Components/ui/badge';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';

const bookings = [
    { student: 'Nurul Aisyah Binti Hassan', matricNo: '2022101234', blockPreference: 'Block A', status: 'Pending' },
    { student: 'Muhammad Irfan bin Ali', matricNo: '2022105678', blockPreference: 'Block B', status: 'Approved' },
    { student: 'Sarah Lim Wei Ling', matricNo: '2022109012', blockPreference: 'Block A', status: 'Approved' },
    { student: 'Aminah binti Rahman', matricNo: '2022103456', blockPreference: 'Block C', status: 'Rejected' },
    { student: 'Ahmad Zaki bin Yusof', matricNo: '2022107890', blockPreference: 'Block D', status: 'Pending' },
    { student: 'Fatimah Zohra Abdullah', matricNo: '2022102345', blockPreference: 'Block B', status: 'Approved' },
    { student: 'Chong Wei Ming', matricNo: '2022106789', blockPreference: 'Block E', status: 'Rejected' },
    { student: 'Razif bin Ismail', matricNo: '2022100123', blockPreference: 'Block A', status: 'Pending' },
];
</script>

<template>
    <HepaLayout title="Hostel Booking" eyebrow="Residential">
        <div class="mb-4 flex items-center justify-between">
            <div class="relative w-64 sm:w-80">
                <Search class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                <Input class="pl-9 h-9 bg-muted border-none placeholder:text-muted-foreground" placeholder="Search bookings..." />
            </div>
            <Button size="sm" class="gap-2">
                Export List
            </Button>
        </div>

        <AppDataCard title="Booking Applications" icon="home" variant="section">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Student Name</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Matric No</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Block Preference</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="b in bookings" :key="b.matricNo" class="border-b last:border-0 group">
                            <td class="py-3 font-medium">{{ b.student }}</td>
                            <td class="py-3 font-mono text-xs">{{ b.matricNo }}</td>
                            <td class="py-3 text-muted-foreground">{{ b.blockPreference }}</td>
                            <td class="py-3">
                                <Badge
                                    v-if="b.status === 'Pending'"
                                    variant="warning"
                                    class="text-[10px] px-2"
                                >
                                    Pending
                                </Badge>
                                <Badge
                                    v-else-if="b.status === 'Approved'"
                                    variant="success"
                                    class="text-[10px] px-2"
                                >
                                    Approved
                                </Badge>
                                <Badge
                                    v-else
                                    variant="destructive"
                                    class="text-[10px] px-2"
                                >
                                    Rejected
                                </Badge>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppDataCard>
    </HepaLayout>
</template>
