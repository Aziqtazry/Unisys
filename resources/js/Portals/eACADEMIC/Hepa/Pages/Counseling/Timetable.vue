<script setup lang="ts">
import { CalendarDays, Search } from '@lucide/vue';
import HepaLayout from '../../Layouts/HepaLayout.vue';
import { AppDataCard } from '@/Shared/Components';
import { Badge } from '@/Shared/Components/ui/badge';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';

const timetable = [
    { counselor: 'Dr. Lim Wei Jie', day: 'Monday', timeSlot: '9:00 AM - 10:00 AM', student: 'Nurul Aisyah Binti Hassan', status: 'Booked' },
    { counselor: 'Dr. Raja Amirah', day: 'Monday', timeSlot: '10:00 AM - 11:00 AM', student: '', status: 'Available' },
    { counselor: 'Dr. Tan Kok Wei', day: 'Tuesday', timeSlot: '2:00 PM - 3:00 PM', student: 'Ahmad Zaki bin Yusof', status: 'Booked' },
    { counselor: 'Dr. Noorashikin', day: 'Wednesday', timeSlot: '11:00 AM - 12:00 PM', student: 'Sarah Lim Wei Ling', status: 'Booked' },
    { counselor: 'Dr. Lim Wei Jie', day: 'Thursday', timeSlot: '9:00 AM - 10:00 AM', student: '', status: 'Available' },
    { counselor: 'Dr. Raja Amirah', day: 'Friday', timeSlot: '3:00 PM - 4:00 PM', student: 'Fatimah Zohra Abdullah', status: 'Booked' },
];

const statusVariant = (s: string) => s === 'Booked' ? 'secondary' : 'success';
</script>

<template>
    <HepaLayout title="Counseling Timetable" eyebrow="Student Affairs">
        <div class="mb-4 flex items-center justify-between">
            <div class="relative w-64 sm:w-80">
                <Search class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-muted-foreground" />
                <Input class="pl-9 h-9 bg-muted border-none placeholder:text-muted-foreground" placeholder="Search timetable..." />
            </div>
            <Button size="sm" class="gap-2">
                <CalendarDays class="size-4" /> Update Schedule
            </Button>
        </div>

        <AppDataCard title="Weekly Counseling Schedule" icon="calendar" variant="section">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b">
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Counselor</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Day</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Time Slot</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Student</th>
                            <th class="pb-2 pt-1 text-left font-medium text-muted-foreground">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="slot in timetable" :key="slot.counselor + slot.day + slot.timeSlot" class="border-b last:border-0 group">
                            <td class="py-3 font-medium">{{ slot.counselor }}</td>
                            <td class="py-3 text-muted-foreground">{{ slot.day }}</td>
                            <td class="py-3">{{ slot.timeSlot }}</td>
                            <td class="py-3">
                                <span v-if="slot.student" class="font-medium">{{ slot.student }}</span>
                                <span v-else class="text-muted-foreground">—</span>
                            </td>
                            <td class="py-3">
                                <Badge :variant="statusVariant(slot.status)" class="text-[10px] px-2">
                                    {{ slot.status }}
                                </Badge>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </AppDataCard>
    </HepaLayout>
</template>
