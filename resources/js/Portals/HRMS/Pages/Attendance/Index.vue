<script setup lang="ts">
import { CalendarDays, ChevronLeft, ChevronRight, Clock3, Download, Info, TimerReset } from '@lucide/vue';
import HRMSLayout from '../../Layouts/HRMSLayout.vue';
import StatusPill from '../../Components/StatusPill.vue';
import { Badge } from '@/Shared/Components/ui/badge';
import { Button } from '@/Shared/Components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/Shared/Components/ui/card';
import { Select } from '@/Shared/Components/ui/select';

type AttendanceTone = 'green' | 'yellow' | 'red' | 'blue' | 'gray';

type CalendarDay = {
    day: number;
    date: string;
    shift: string;
    in: string;
    out: string;
    hours: string;
    status: string;
    tone: AttendanceTone;
    source: string;
    note?: string;
};

const summary = [
    { label: 'Present days', value: '18', helper: 'This month', tone: 'green' as const },
    { label: 'Late check-ins', value: '2', helper: 'Requires supervisor note', tone: 'yellow' as const },
    { label: 'Missing punches', value: '1', helper: 'Pending correction', tone: 'red' as const },
    { label: 'Overtime signals', value: '6h 30m', helper: 'From attendance machine', tone: 'blue' as const },
];

const weekdays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

const calendarDays: Array<CalendarDay | null> = [
    null,
    { day: 1, date: '1 Jun 2026', shift: 'Weekend', in: '-', out: '-', hours: '-', status: 'Rest Day', tone: 'gray', source: 'Shift roster' },
    { day: 2, date: '2 Jun 2026', shift: 'Office Hours', in: '08:20 AM', out: '05:34 PM', hours: '9h 14m', status: 'Present', tone: 'green', source: 'Machine placeholder' },
    { day: 3, date: '3 Jun 2026', shift: 'Office Hours', in: '08:31 AM', out: '05:32 PM', hours: '9h 01m', status: 'Present', tone: 'green', source: 'Machine placeholder' },
    { day: 4, date: '4 Jun 2026', shift: 'Office Hours', in: '08:48 AM', out: '05:29 PM', hours: '8h 41m', status: 'Late', tone: 'yellow', source: 'Machine placeholder', note: 'Clock-in after grace period.' },
    { day: 5, date: '5 Jun 2026', shift: 'Office Hours', in: '08:25 AM', out: '05:40 PM', hours: '9h 15m', status: 'Present', tone: 'green', source: 'Machine placeholder' },
    { day: 6, date: '6 Jun 2026', shift: 'Office Hours', in: '08:19 AM', out: '06:48 PM', hours: '10h 29m', status: 'Overtime', tone: 'blue', source: 'Machine placeholder', note: 'Potential overtime signal.' },
    { day: 7, date: '7 Jun 2026', shift: 'Weekend', in: '-', out: '-', hours: '-', status: 'Rest Day', tone: 'gray', source: 'Shift roster' },
    { day: 8, date: '8 Jun 2026', shift: 'Weekend', in: '-', out: '-', hours: '-', status: 'Rest Day', tone: 'gray', source: 'Shift roster' },
    { day: 9, date: '9 Jun 2026', shift: 'Office Hours', in: '08:27 AM', out: '05:33 PM', hours: '9h 06m', status: 'Present', tone: 'green', source: 'Machine placeholder' },
    { day: 10, date: '10 Jun 2026', shift: 'Annual Leave', in: '-', out: '-', hours: '-', status: 'On Leave', tone: 'blue', source: 'Leave module' },
    { day: 11, date: '11 Jun 2026', shift: 'Office Hours', in: '08:21 AM', out: '-', hours: '-', status: 'Missing Out', tone: 'red', source: 'Machine placeholder', note: 'Employee should submit missing punch correction.' },
    { day: 12, date: '12 Jun 2026', shift: 'Office Hours', in: '08:52 AM', out: '05:31 PM', hours: '8h 39m', status: 'Late', tone: 'yellow', source: 'Machine placeholder', note: 'Requires superior note if justified.' },
    { day: 13, date: '13 Jun 2026', shift: 'Office Hours', in: '08:23 AM', out: '05:38 PM', hours: '9h 15m', status: 'Present', tone: 'green', source: 'Machine placeholder' },
    { day: 14, date: '14 Jun 2026', shift: 'Weekend', in: '-', out: '-', hours: '-', status: 'Rest Day', tone: 'gray', source: 'Shift roster' },
    { day: 15, date: '15 Jun 2026', shift: 'Weekend', in: '-', out: '-', hours: '-', status: 'Rest Day', tone: 'gray', source: 'Shift roster' },
    { day: 16, date: '16 Jun 2026', shift: 'Office Hours', in: 'Scheduled', out: 'Scheduled', hours: '-', status: 'Upcoming', tone: 'gray', source: 'Shift roster' },
    { day: 17, date: '17 Jun 2026', shift: 'Office Hours', in: 'Scheduled', out: 'Scheduled', hours: '-', status: 'Upcoming', tone: 'gray', source: 'Shift roster' },
    { day: 18, date: '18 Jun 2026', shift: 'Office Hours', in: 'Scheduled', out: 'Scheduled', hours: '-', status: 'Upcoming', tone: 'gray', source: 'Shift roster' },
    { day: 19, date: '19 Jun 2026', shift: 'Office Hours', in: 'Scheduled', out: 'Scheduled', hours: '-', status: 'Upcoming', tone: 'gray', source: 'Shift roster' },
    { day: 20, date: '20 Jun 2026', shift: 'Office Hours', in: 'Scheduled', out: 'Scheduled', hours: '-', status: 'Upcoming', tone: 'gray', source: 'Shift roster' },
    { day: 21, date: '21 Jun 2026', shift: 'Weekend', in: '-', out: '-', hours: '-', status: 'Rest Day', tone: 'gray', source: 'Shift roster' },
    { day: 22, date: '22 Jun 2026', shift: 'Weekend', in: '-', out: '-', hours: '-', status: 'Rest Day', tone: 'gray', source: 'Shift roster' },
    { day: 23, date: '23 Jun 2026', shift: 'Office Hours', in: 'Scheduled', out: 'Scheduled', hours: '-', status: 'Upcoming', tone: 'gray', source: 'Shift roster' },
    { day: 24, date: '24 Jun 2026', shift: 'Office Hours', in: 'Scheduled', out: 'Scheduled', hours: '-', status: 'Upcoming', tone: 'gray', source: 'Shift roster' },
    { day: 25, date: '25 Jun 2026', shift: 'Office Hours', in: 'Scheduled', out: 'Scheduled', hours: '-', status: 'Upcoming', tone: 'gray', source: 'Shift roster' },
    { day: 26, date: '26 Jun 2026', shift: 'Office Hours', in: 'Scheduled', out: 'Scheduled', hours: '-', status: 'Upcoming', tone: 'gray', source: 'Shift roster' },
    { day: 27, date: '27 Jun 2026', shift: 'Office Hours', in: 'Scheduled', out: 'Scheduled', hours: '-', status: 'Upcoming', tone: 'gray', source: 'Shift roster' },
    { day: 28, date: '28 Jun 2026', shift: 'Weekend', in: '-', out: '-', hours: '-', status: 'Rest Day', tone: 'gray', source: 'Shift roster' },
    { day: 29, date: '29 Jun 2026', shift: 'Weekend', in: '-', out: '-', hours: '-', status: 'Rest Day', tone: 'gray', source: 'Shift roster' },
    { day: 30, date: '30 Jun 2026', shift: 'Office Hours', in: 'Scheduled', out: 'Scheduled', hours: '-', status: 'Upcoming', tone: 'gray', source: 'Shift roster' },
    null,
    null,
    null,
    null,
];

const selectedDay = calendarDays.find((day) => day?.day === 13) as CalendarDay;
const exceptions = calendarDays.filter((day): day is CalendarDay => Boolean(day && ['Late', 'Missing Out', 'Overtime', 'On Leave'].includes(day.status)));

const dayToneClasses: Record<AttendanceTone, string> = {
    green: 'border-emerald-200 bg-emerald-50 text-emerald-800',
    yellow: 'border-amber-200 bg-amber-50 text-amber-800',
    red: 'border-rose-200 bg-rose-50 text-rose-800',
    blue: 'border-blue-200 bg-blue-50 text-blue-800',
    gray: 'border-border bg-muted/60 text-muted-foreground',
};

const dotToneClasses: Record<AttendanceTone, string> = {
    green: 'bg-emerald-500',
    yellow: 'bg-amber-500',
    red: 'bg-rose-500',
    blue: 'bg-blue-500',
    gray: 'bg-muted-foreground/50',
};
</script>

<template>
    <HRMSLayout title="My Attendance">
        <section class="grid gap-4 md:grid-cols-4">
            <Card v-for="item in summary" :key="item.label">
                <CardContent class="p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">{{ item.label }}</p>
                            <p class="mt-2 text-3xl font-bold tracking-tight text-card-foreground">{{ item.value }}</p>
                        </div>
                        <StatusPill :tone="item.tone">{{ item.helper }}</StatusPill>
                    </div>
                </CardContent>
            </Card>
        </section>

        <section class="mt-6 grid gap-6 xl:grid-cols-[1fr_22rem]">
            <Card>
                <CardHeader class="gap-4 space-y-0 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <CardTitle class="flex items-center gap-2">
                            <CalendarDays class="h-5 w-5 text-primary" />
                            June 2026 attendance calendar
                        </CardTitle>
                        <p class="mt-1 text-sm text-muted-foreground">Calendar-first view so employees can quickly scan attendance status by day.</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <Button variant="outline" size="icon" type="button" aria-label="Previous month">
                            <ChevronLeft class="h-4 w-4" />
                        </Button>
                        <Select class="w-40"><option>June 2026</option><option>May 2026</option><option>April 2026</option></Select>
                        <Button variant="outline" size="icon" type="button" aria-label="Next month">
                            <ChevronRight class="h-4 w-4" />
                        </Button>
                        <Button variant="outline" type="button">
                            <Download class="h-4 w-4" />
                            Export
                        </Button>
                    </div>
                </CardHeader>
                <CardContent>
                    <div class="mb-4 flex flex-wrap gap-2">
                        <Badge variant="outline" class="gap-1.5"><span class="h-2 w-2 rounded-full bg-emerald-500" />Present</Badge>
                        <Badge variant="outline" class="gap-1.5"><span class="h-2 w-2 rounded-full bg-amber-500" />Late</Badge>
                        <Badge variant="outline" class="gap-1.5"><span class="h-2 w-2 rounded-full bg-rose-500" />Missing punch</Badge>
                        <Badge variant="outline" class="gap-1.5"><span class="h-2 w-2 rounded-full bg-blue-500" />Leave / overtime</Badge>
                        <Badge variant="outline" class="gap-1.5"><span class="h-2 w-2 rounded-full bg-muted-foreground/50" />Rest / upcoming</Badge>
                    </div>

                    <div class="overflow-hidden rounded-xl border border-border">
                        <div class="grid grid-cols-7 border-b border-border bg-muted text-center text-xs font-bold uppercase tracking-wide text-muted-foreground">
                            <div v-for="weekday in weekdays" :key="weekday" class="px-2 py-3">{{ weekday }}</div>
                        </div>

                        <div class="grid grid-cols-7 bg-border gap-px">
                            <div v-for="(day, index) in calendarDays" :key="day?.date ?? `empty-${index}`" class="min-h-32 bg-card p-2">
                                <div v-if="day" :class="['flex h-full flex-col rounded-lg border p-3', dayToneClasses[day.tone], day.day === selectedDay.day ? 'ring-2 ring-primary ring-offset-2 ring-offset-background' : '']">
                                    <div class="flex items-start justify-between gap-2">
                                        <span class="text-sm font-bold">{{ day.day }}</span>
                                        <span :class="['mt-1 h-2.5 w-2.5 rounded-full', dotToneClasses[day.tone]]" />
                                    </div>
                                    <p class="mt-3 text-xs font-semibold">{{ day.status }}</p>
                                    <div class="mt-auto space-y-1 pt-3 text-[11px] leading-4">
                                        <p>{{ day.in }} → {{ day.out }}</p>
                                        <p>{{ day.hours }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <div class="space-y-6">
                <Card>
                    <CardHeader>
                        <CardTitle>Selected day</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div>
                            <p class="text-sm text-muted-foreground">{{ selectedDay.date }}</p>
                            <div class="mt-2 flex items-center justify-between gap-3">
                                <p class="text-xl font-bold text-foreground">{{ selectedDay.shift }}</p>
                                <StatusPill :tone="selectedDay.tone">{{ selectedDay.status }}</StatusPill>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3 text-sm">
                            <div class="rounded-lg bg-muted p-3">
                                <p class="text-xs font-semibold uppercase tracking-wide text-muted-foreground">Clock in</p>
                                <p class="mt-1 font-bold text-foreground">{{ selectedDay.in }}</p>
                            </div>
                            <div class="rounded-lg bg-muted p-3">
                                <p class="text-xs font-semibold uppercase tracking-wide text-muted-foreground">Clock out</p>
                                <p class="mt-1 font-bold text-foreground">{{ selectedDay.out }}</p>
                            </div>
                            <div class="rounded-lg bg-muted p-3">
                                <p class="text-xs font-semibold uppercase tracking-wide text-muted-foreground">Hours</p>
                                <p class="mt-1 font-bold text-foreground">{{ selectedDay.hours }}</p>
                            </div>
                            <div class="rounded-lg bg-muted p-3">
                                <p class="text-xs font-semibold uppercase tracking-wide text-muted-foreground">Source</p>
                                <p class="mt-1 font-bold text-foreground">{{ selectedDay.source }}</p>
                            </div>
                        </div>

                        <div class="rounded-lg border border-border p-3 text-sm text-muted-foreground">
                            Attendance machine records will populate this detail panel later. This is sample UI data for now.
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Needs attention</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-3">
                        <div v-for="item in exceptions" :key="item.date" class="rounded-lg border border-border p-3">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="font-semibold text-foreground">{{ item.date }}</p>
                                    <p class="mt-1 text-sm text-muted-foreground">{{ item.in }} → {{ item.out }}</p>
                                </div>
                                <StatusPill :tone="item.tone">{{ item.status }}</StatusPill>
                            </div>
                            <p v-if="item.note" class="mt-2 text-xs text-muted-foreground">{{ item.note }}</p>
                        </div>
                    </CardContent>
                </Card>

                <Card class="border-primary/15 bg-primary/5">
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Clock3 class="h-5 w-5 text-primary" />
                            Machine integration placeholder
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-3 text-sm text-muted-foreground">
                        <p>Attendance records will be synced from the attendance machine later. This calendar currently uses sample records.</p>
                        <div class="rounded-lg bg-background p-4">
                            <p class="font-semibold text-foreground">Future behavior</p>
                            <p class="mt-1">Import clock-in/out logs, match them to employee IDs, flag late/missing punches, then feed overtime and attendance reports.</p>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <TimerReset class="h-5 w-5 text-amber-600" />
                            Correction workflow
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-3 text-sm text-muted-foreground">
                        <div class="flex items-start gap-3 rounded-lg border border-border p-3">
                            <Info class="mt-0.5 h-4 w-4 text-primary" />
                            <p>Missing punch corrections should route to the employee's superior before HR finalizes the record.</p>
                        </div>
                        <Badge variant="muted">Placeholder only — no database write yet</Badge>
                    </CardContent>
                </Card>
            </div>
        </section>
    </HRMSLayout>
</template>
