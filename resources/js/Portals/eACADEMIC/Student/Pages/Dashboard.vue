<script setup lang="ts">
import { ref, computed } from 'vue';
import {
    AlertCircle,
    ArrowRight,
    BookOpenCheck,
    CalendarDays,
    CheckCircle2,
    ChevronLeft,
    ChevronRight,
    Clock,
    FileText,
    Landmark,
    MapPin,
    MoreHorizontal,
    Sparkles,
    UsersRound,
} from '@lucide/vue';
import StudentLayout from '../Layouts/StudentLayout.vue';
import { Alert, AlertDescription, AlertTitle } from '@/Shared/Components/ui/alert';
import { Badge } from '@/Shared/Components/ui/badge';
import { Button } from '@/Shared/Components/ui/button';
import { ButtonGroup } from '@/Shared/Components/ui/button-group';
import { Card, CardContent, CardDescription, CardFooter, CardHeader, CardTitle } from '@/Shared/Components/ui/card';
import { AppDataCard } from '@/Shared/Components';
import { Separator } from '@/Shared/Components/ui/separator';
import { Item, ItemContent, ItemDescription, ItemMedia, ItemTitle } from '@/Shared/Components/ui/item';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
} from '@/Shared/Components/ui/dialog';
import {
    Tooltip,
    TooltipContent,
    TooltipProvider,
    TooltipTrigger,
} from '@/Shared/Components/ui/tooltip';

const selectedDay = ref('Wednesday');

const selectedAnnouncement = ref<any>(null);
const isAnnouncementModalOpen = ref(false);

const openAnnouncement = (ann: any) => {
    selectedAnnouncement.value = ann;
    isAnnouncementModalOpen.value = true;
};

const announcements = ref([
    { id: 1, title: 'Final Examination Registration & Finance Hold', date: '24 Oct 2026', category: 'Academic', isNew: true, content: 'The official timetable for Semester 4 final examinations has been published. Please verify your registered courses and clear any outstanding finance holds before 30th October to generate your examination slip.' },
    { id: 2, title: 'Hostel Application Open for Next Semester (Sem 5)', date: '20 Oct 2026', category: 'Residential', isNew: true, content: 'Hostel applications for Semester 5 are now officially open. Please submit your application via the residential portal by 15th November 2026. Late applications will not be entertained.' },
    { id: 3, title: 'Scheduled Maintenance Notice: Student Portal', date: '18 Oct 2026', category: 'IT Support', isNew: false, content: 'Please be informed that the Student Portal will undergo scheduled maintenance on Saturday, 31st October from 2:00 AM to 4:00 AM. Access to the portal will be temporarily unavailable during this period.' },
    { id: 4, title: 'Library Extended Operating Hours for Revision Week', date: '15 Oct 2026', category: 'Facilities', isNew: false, content: 'In preparation for the upcoming final exams, the main library will extend its operating hours to 24/7 starting from 1st November until the end of the examination period.' },
]);

const announcementPage = ref(0);
const announcementPageSize = 3;
const announcementPageCount = Math.ceil(announcements.value.length / announcementPageSize);
const pagedAnnouncements = computed(() => {
    const start = announcementPage.value * announcementPageSize;
    return announcements.value.slice(start, start + announcementPageSize);
});
const nextPage = () => { announcementPage.value = (announcementPage.value + 1) % announcementPageCount; };
const prevPage = () => { announcementPage.value = (announcementPage.value - 1 + announcementPageCount) % announcementPageCount; };

const weeklySchedule = [
    { day: 'Monday', classes: [
        { time: '08:00 AM - 10:00 AM', course: 'Web Application Development', code: 'DCS2113', location: 'Lab 3, Block B', type: 'Lab', color: 'bg-blue-500/10 text-blue-700 border-blue-200' },
        { time: '11:00 AM - 01:00 PM', course: 'Database Systems', code: 'DCS2233', location: 'LT 1, Block A', type: 'Lecture', color: 'bg-indigo-500/10 text-indigo-700 border-indigo-200' }
    ]},
    { day: 'Tuesday', classes: [
        { time: '09:00 AM - 11:00 AM', course: 'Software Engineering', code: 'DCS2313', location: 'Classroom 4', type: 'Tutorial', color: 'bg-emerald-500/10 text-emerald-700 border-emerald-200' },
        { time: '02:00 PM - 05:00 PM', course: 'Computer Networks', code: 'DCS2453', location: 'Lab 1, Block C', type: 'Lab', color: 'bg-rose-500/10 text-rose-700 border-rose-200' }
    ]},
    { day: 'Wednesday', classes: [
        { time: '08:00 AM - 10:00 AM', course: 'Web Application Development', code: 'DCS2113', location: 'Lab 3, Block B', type: 'Lab', color: 'bg-blue-500/10 text-blue-700 border-blue-200' },
        { time: '11:00 AM - 01:00 PM', course: 'Database Systems', code: 'DCS2233', location: 'LT 1, Block A', type: 'Lecture', color: 'bg-indigo-500/10 text-indigo-700 border-indigo-200' },
        { time: '02:00 PM - 04:00 PM', course: 'Computer Networks', code: 'DCS2453', location: 'Lab 1, Block C', type: 'Lab', color: 'bg-rose-500/10 text-rose-700 border-rose-200' }
    ]},
    { day: 'Thursday', classes: [
        { time: '10:00 AM - 12:00 PM', course: 'Database Systems', code: 'DCS2233', location: 'Lab 2, Block B', type: 'Lab', color: 'bg-indigo-500/10 text-indigo-700 border-indigo-200' },
        { time: '02:00 PM - 04:00 PM', course: 'Software Engineering', code: 'DCS2313', location: 'LT 2, Block A', type: 'Lecture', color: 'bg-emerald-500/10 text-emerald-700 border-emerald-200' }
    ]},
    { day: 'Friday', classes: []}
];

interface Semester {
    id: number;
    label: string;            // "Sem 1"
    session: string;          // "1 / 20222023"
    startDate: string;        // "Oct 2022"
    endDate: string;          // "Feb 2023"
    status: 'completed' | 'current' | 'upcoming';
    credits: number;
    gpa: number | null;       // null if upcoming or in-progress
    cgpa: number | null;      // cumulative at end of semester, null for upcoming
}

const semesters: Semester[] = [
    { id: 1, label: 'Sem 1', session: '1 / 20222023', startDate: 'Oct 2022', endDate: 'Feb 2023', status: 'completed', credits: 18, gpa: 3.42, cgpa: 3.42 },
    { id: 2, label: 'Sem 2', session: '2 / 20222023', startDate: 'Mar 2023', endDate: 'Aug 2023', status: 'completed', credits: 17, gpa: 3.45, cgpa: 3.43 },
    { id: 3, label: 'Sem 3', session: '1 / 20232024', startDate: 'Oct 2023', endDate: 'Feb 2024', status: 'completed', credits: 18, gpa: 3.21, cgpa: 3.36 },
    { id: 4, label: 'Sem 4', session: '2 / 20232024', startDate: 'Mar 2024', endDate: 'Aug 2024', status: 'completed', credits: 17, gpa: 3.30, cgpa: 3.34 },
    { id: 5, label: 'Sem 5', session: '1 / 20242025', startDate: 'Oct 2024', endDate: 'Feb 2025', status: 'completed', credits: 18, gpa: 3.55, cgpa: 3.39 },
    { id: 6, label: 'Sem 6', session: '2 / 20242025', startDate: 'Mar 2025', endDate: 'Aug 2025', status: 'completed', credits: 17, gpa: 3.48, cgpa: 3.40 },
    { id: 7, label: 'Sem 7', session: '1 / 20252026', startDate: 'Oct 2025', endDate: 'Feb 2026', status: 'current',  credits: 18, gpa: null,  cgpa: null },
    { id: 8, label: 'Sem 8', session: '2 / 20252026', startDate: 'Mar 2026', endDate: 'Aug 2026', status: 'upcoming', credits: 18, gpa: null,  cgpa: null },
];

const currentSemester = semesters.find(s => s.status === 'current');

interface WeekPhase {
    type: 'add-drop' | 'lecture' | 'mid-term-break' | 'mid-term-exam' | 'study-week' | 'final-exam' | 'break';
    label: string;
    shortLabel: string;
    color: string;       // tailwind bg class for the block
    textColor: string;   // tailwind text class
    ringColor: string;   // tailwind ring class for the current-week highlight
}

interface Week {
    number: number;            // 1-14
    label: string;            // "Week 1"
    dateRange: string;        // "13 - 19 Oct"
    phase: WeekPhase;
}

const weekPhases: Record<WeekPhase['type'], WeekPhase> = {
    'add-drop':       { type: 'add-drop',       label: 'Add / Drop',           shortLabel: 'Add/Drop',   color: 'bg-amber-500/25 border-amber-500/40',  textColor: 'text-amber-700',  ringColor: 'ring-amber-500/40' },
    'lecture':        { type: 'lecture',        label: 'Lecture Week',         shortLabel: 'Lecture',    color: 'bg-primary/20 border-primary/40',       textColor: 'text-primary',                       ringColor: 'ring-primary/40' },
    'mid-term-break': { type: 'mid-term-break', label: 'Mid-Term Break',       shortLabel: 'Break',      color: 'bg-muted border-border',                textColor: 'text-muted-foreground',              ringColor: 'ring-muted-foreground/30' },
    'mid-term-exam':  { type: 'mid-term-exam',  label: 'Mid-Term Exam',        shortLabel: 'Mid-Term',   color: 'bg-rose-500/25 border-rose-500/40',     textColor: 'text-rose-700',    ringColor: 'ring-rose-500/40' },
    'study-week':     { type: 'study-week',     label: 'Study Week',           shortLabel: 'Study',      color: 'bg-violet-500/25 border-violet-500/40', textColor: 'text-violet-700', ringColor: 'ring-violet-500/40' },
    'final-exam':     { type: 'final-exam',     label: 'Final Examination',    shortLabel: 'Final',      color: 'bg-emerald-500/25 border-emerald-500/40', textColor: 'text-emerald-700', ringColor: 'ring-emerald-500/40' },
    'break':          { type: 'break',          label: 'Semester Break',       shortLabel: 'Break',      color: 'bg-muted border-border',                textColor: 'text-muted-foreground',              ringColor: 'ring-muted-foreground/30' },
};

// Current semester: 1 / 20252026, Oct 2025 - Feb 2026
// Current date: ~24 Oct 2026 → actually late October, well into the semester
// Let me realign: announcement is 24 Oct 2026 which is the FINAL EXAM registration deadline
// So current = early Nov 2026, and the student is in mid-lecture weeks or near mid-term
// Re-think: dashboard has "12 months remaining" + "Sem 5 hostel application open"
// → current is Sem 7 (1/20252026 = Oct 2025 - Feb 2026)
// Wait that doesn't match "24 Oct 2026" dates. Let me use: current semester is 1/20252026
// starting Oct 2026. The 24 Oct 2026 announcement is "final exam registration" which
// is at the END of the semester, not the start. Re-read: "Final Examination Registration
// & Finance Hold" — this is the registration for finals, which happens during study week.
// So we're in STUDY WEEK right now.

const semesterWeeks: Week[] = [
    { number: 1,  label: 'Week 1',  dateRange: '6 - 12 Oct',     phase: weekPhases['add-drop'] },
    { number: 2,  label: 'Week 2',  dateRange: '13 - 19 Oct',    phase: weekPhases['lecture'] },
    { number: 3,  label: 'Week 3',  dateRange: '20 - 26 Oct',    phase: weekPhases['lecture'] },
    { number: 4,  label: 'Week 4',  dateRange: '27 Oct - 2 Nov', phase: weekPhases['lecture'] },
    { number: 5,  label: 'Week 5',  dateRange: '3 - 9 Nov',      phase: weekPhases['mid-term-exam'] },
    { number: 6,  label: 'Week 6',  dateRange: '10 - 16 Nov',    phase: weekPhases['mid-term-break'] },
    { number: 7,  label: 'Week 7',  dateRange: '17 - 23 Nov',    phase: weekPhases['lecture'] },
    { number: 8,  label: 'Week 8',  dateRange: '24 - 30 Nov',    phase: weekPhases['lecture'] },
    { number: 9,  label: 'Week 9',  dateRange: '1 - 7 Dec',      phase: weekPhases['lecture'] },
    { number: 10, label: 'Week 10', dateRange: '8 - 14 Dec',     phase: weekPhases['lecture'] },
    { number: 11, label: 'Week 11', dateRange: '15 - 21 Dec',    phase: weekPhases['lecture'] },
    { number: 12, label: 'Week 12', dateRange: '22 - 28 Dec',    phase: weekPhases['study-week'] },
    { number: 13, label: 'Week 13', dateRange: '29 Dec - 4 Jan', phase: weekPhases['final-exam'] },
    { number: 14, label: 'Week 14', dateRange: '5 - 11 Jan',     phase: weekPhases['final-exam'] },
];

// The dashboard's "today" — used to highlight the current week
const today = new Date('2026-10-24');
const currentWeek = semesterWeeks.find(w => {
    const m = w.dateRange.match(/(\d+)\s*-\s*(\d+)\s+(\w+)/);
    if (!m) return false;
    const monthMap: Record<string, number> = { Jan: 0, Feb: 1, Mar: 2, Apr: 3, May: 4, Jun: 5, Jul: 6, Aug: 7, Sep: 8, Oct: 9, Nov: 10, Dec: 11 };
    const startDay = parseInt(m[1], 10);
    const endDay = parseInt(m[2], 10);
    const month = monthMap[m[3]] ?? -1;
    if (month === -1) return false;
    const year = (month === 11 || month === 0) && startDay > 20 ? 2027 : 2026;
    const start = new Date(year, month, startDay);
    const end = new Date(year, month, endDay);
    return today >= start && today <= end;
}) ?? semesterWeeks[2];  // fallback to Week 3 if no match

// --- Semester Timeline ---
// Parse week date ranges like "6 - 12 Oct", "27 Oct - 2 Nov", "29 Dec - 4 Jan"
function parseDateRange(dateRange: string): { start: Date; end: Date } | null {
    const monthMap: Record<string, number> = { Jan: 0, Feb: 1, Mar: 2, Apr: 3, May: 4, Jun: 5, Jul: 6, Aug: 7, Sep: 8, Oct: 9, Nov: 10, Dec: 11 };
    const yearFor = (m: number) => m === 0 ? 2027 : 2026; // Jan → 2027, everything else → 2026

    // "DD - DD MMM" (same month)
    let m = dateRange.match(/^(\d+)\s*-\s*(\d+)\s+(\w+)$/);
    if (m) {
        const month = monthMap[m[3]] ?? -1;
        if (month === -1) return null;
        const y = yearFor(month);
        return { start: new Date(y, month, +m[1]), end: new Date(y, month, +m[2]) };
    }
    // "DD MMM - DD MMM" (cross month)
    m = dateRange.match(/^(\d+)\s+(\w+)\s*-\s*(\d+)\s+(\w+)$/);
    if (m) {
        const sMonth = monthMap[m[2]] ?? -1;
        const eMonth = monthMap[m[4]] ?? -1;
        if (sMonth === -1 || eMonth === -1) return null;
        return { start: new Date(yearFor(sMonth), sMonth, +m[1]), end: new Date(yearFor(eMonth), eMonth, +m[3]) };
    }
    return null;
}

const semesterDates = computed(() => {
    const first = parseDateRange(semesterWeeks[0].dateRange);
    const last = parseDateRange(semesterWeeks[semesterWeeks.length - 1].dateRange);
    if (!first || !last) return null;
    return { start: first.start, end: last.end };
});

// Day-level progress: exact position of today within the semester
const progressPct = computed(() => {
    const sd = semesterDates.value;
    if (!sd) return 0;
    const totalMs = sd.end.getTime() - sd.start.getTime();
    const elapsedMs = today.getTime() - sd.start.getTime();
    return Math.max(0, Math.min(100, (elapsedMs / totalMs) * 100));
});

// Days into current week (for tooltip detail)
const currentWeekDaysIn = computed(() => {
    const wd = parseDateRange(currentWeek.dateRange);
    if (!wd) return 0;
    return Math.floor((today.getTime() - wd.start.getTime()) / (1000 * 60 * 60 * 24)) + 1;
});

const weeksRemaining = computed(() => Math.max(0, semesterWeeks.length - currentWeek.number));

// Clicking a week segment could scroll to details, etc. — placeholder for now
const selectWeek = (_weekNumber: number) => {};

const checklist = [
    { title: 'Confirm registered courses', description: 'Review credit load and clash warnings before add/drop closes.', urgent: true },
    { title: 'Clear finance hold', description: 'Outstanding balance affects final examination slip release.', urgent: true },
    { title: 'Hostel application', description: 'Next semester hostel application is now open.', urgent: false },
];
</script>

<template>
    <StudentLayout title="Dashboard" eyebrow="Overview">
        
        <!-- Announcements Section -->
        <AppDataCard title="University Announcements" icon="megaphone" variant="data" class="mb-3 shadow-sm border">
            <template #actions>
                <div class="flex items-center gap-1">
                    <Badge variant="secondary" class="text-[10px]">{{ announcements.length }} Total</Badge>
                    <Button variant="ghost" size="icon" class="size-6" :disabled="announcementPageCount <= 1" @click="prevPage">
                        <ChevronLeft class="size-3.5" />
                    </Button>
                    <span class="text-[10px] font-medium text-muted-foreground tabular-nums">{{ announcementPage + 1 }}/{{ announcementPageCount }}</span>
                    <Button variant="ghost" size="icon" class="size-6" :disabled="announcementPageCount <= 1" @click="nextPage">
                        <ChevronRight class="size-3.5" />
                    </Button>
                </div>
            </template>
            <div class="divide-y">
                <Item
                    v-for="ann in pagedAnnouncements" :key="ann.id"
                    as="button"
                    @click="openAnnouncement(ann)"
                    class="w-full rounded-none border-0 text-left hover:bg-muted/50 sm:flex-nowrap"
                >
                    <ItemMedia class="hidden w-24 justify-start text-xs font-medium text-muted-foreground sm:flex">
                        {{ ann.date }}
                    </ItemMedia>
                    <ItemContent>
                        <div class="flex items-center gap-2 mb-1">
                            <Badge variant="outline" class="text-[9px] uppercase tracking-wider px-1.5 h-4">{{ ann.category }}</Badge>
                            <Badge v-if="ann.isNew" variant="destructive" class="text-[9px] uppercase tracking-wider px-1.5 h-4">New</Badge>
                        </div>
                        <ItemTitle class="truncate text-sm group-hover/item:text-primary">{{ ann.title }}</ItemTitle>
                        <ItemDescription class="mt-1 flex items-center gap-1.5 truncate text-[10px] sm:hidden">
                            <CalendarDays class="size-3" /> {{ ann.date }}
                        </ItemDescription>
                    </ItemContent>
                    <ItemMedia class="hidden opacity-0 transition-opacity group-hover/item:opacity-100 sm:flex">
                        <ArrowRight class="size-4 text-muted-foreground" />
                    </ItemMedia>
                </Item>
            </div>
        </AppDataCard>

        <!-- Main Content Layout -->
        <div class="grid gap-4 lg:gap-6 lg:grid-cols-[3fr_2fr] mb-3 sm:mb-4">
            <!-- Left Column -->
            <div class="flex flex-col gap-6">
                
                <!-- Weekly Schedule -->
                <AppDataCard title="Weekly Schedule" icon="calendar" variant="section">
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-3 sm:gap-4">
                            <template v-for="schedule in weeklySchedule" :key="schedule.day">
                                <div>
                                    <h3 class="font-semibold text-xs mb-2 flex flex-col xl:flex-row items-start xl:items-center justify-between border-b pb-1.5 gap-1">
                                        <span class="hidden xl:inline">{{ schedule.day }}</span>
                                        <span class="xl:hidden">{{ schedule.day.substring(0, 3) }}</span>
                                        <Badge v-if="schedule.classes.length === 0" variant="secondary" class="text-[9px] font-normal px-1 h-4">Free</Badge>
                                        <Badge v-else variant="outline" class="text-[9px] font-normal px-1 h-4">{{ schedule.classes.length }} Cls</Badge>
                                    </h3>
                                    
                                    <div class="flex flex-col gap-2">
                                        <div v-if="schedule.classes.length === 0" class="text-center py-6 bg-muted/30 rounded-lg border border-dashed text-muted-foreground text-[10px]">
                                            No classes.
                                        </div>
                                        <template v-else>
                                            <div v-for="cls in schedule.classes" :key="cls.code" class="p-2.5 rounded-lg border flex flex-col gap-2 transition-all hover:shadow-sm" :class="cls.color">
                                                <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-1">
                                                    <Badge variant="outline" class="text-[8px] uppercase tracking-wider px-1 h-3.5 border-current/30 text-current bg-background/50 backdrop-blur-sm self-start">{{ cls.type }}</Badge>
                                                    <div class="text-left xl:text-right leading-tight">
                                                        <p class="text-[10px] font-bold">{{ cls.time.split(' - ')[0] }}</p>
                                                    </div>
                                                </div>
                                                <div class="min-w-0 border-t pt-1.5 border-current/20">
                                                    <h4 class="font-medium text-[11px] leading-tight mb-1.5 line-clamp-2" :title="cls.course">{{ cls.course }}</h4>
                                                    <div class="flex flex-col gap-1 text-[9px] opacity-90">
                                                        <span class="flex items-center gap-1 truncate" :title="cls.code"><BookOpenCheck class="size-2.5 shrink-0" /> {{ cls.code }}</span>
                                                        <span class="flex items-center gap-1 truncate" :title="cls.location"><MapPin class="size-2.5 shrink-0" /> {{ cls.location }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </AppDataCard>

            </div>

            <!-- Right Column -->
            <div class="flex flex-col gap-6">

                <!-- Action Center -->
                <AppDataCard title="Action Center" icon="activity" variant="section" class="h-full">
                    <div class="space-y-3">
                        <div
                            v-for="(task, index) in checklist"
                            :key="index"
                            class="flex items-start gap-3 rounded-md border p-3"
                            :class="task.urgent ? 'bg-destructive/5 border-destructive/20' : 'bg-muted/5'"
                        >
                            <div class="mt-0.5 shrink-0">
                                <AlertCircle v-if="task.urgent" class="size-4 text-destructive" />
                                <CheckCircle2 v-else class="size-4 text-primary" />
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <p class="text-sm font-semibold leading-tight">{{ task.title }}</p>
                                    <Badge v-if="task.urgent" variant="destructive" class="text-[10px] h-4 px-1 py-0 uppercase">Urgent</Badge>
                                </div>
                                <p class="text-xs text-muted-foreground leading-tight mt-1">{{ task.description }}</p>
                            </div>
                        </div>
                    </div>
                </AppDataCard>



            </div>
        </div>

        <!-- Semester Timeline (full width, at bottom) -->
        <AppDataCard title="Semester Timeline" icon="calendar" variant="section">
            <template #actions>
                <div class="flex items-center gap-2">
                    <Badge variant="secondary" class="font-mono text-[10px]">
                        {{ currentSemester?.session }}
                    </Badge>
                    <Badge variant="outline" class="text-[10px] font-semibold">
                        <span class="size-1.5 rounded-full bg-primary animate-pulse mr-1.5"></span>
                        Week {{ currentWeek.number }} · {{ currentWeek.phase.label }}
                    </Badge>
                </div>
            </template>

            <!-- Progress bar -->
            <TooltipProvider :delay-duration="150">
                <div class="relative h-10 rounded-lg overflow-hidden border bg-muted/30 flex">
                    <Tooltip v-for="(week, idx) in semesterWeeks" :key="idx">
                        <TooltipTrigger as-child>
                            <div
                                class="relative flex-1 flex items-center justify-center cursor-pointer border-r last:border-r-0 transition-colors hover:brightness-110"
                                :class="week.phase.color"
                                @click="selectWeek(week.number)"
                            >
                                <span
                                    class="text-[9px] font-semibold tabular-nums text-muted-foreground"
                                >W{{ week.number }}</span>
                            </div>
                        </TooltipTrigger>
                        <TooltipContent side="top" class="text-xs">
                            <div class="flex flex-col gap-0.5">
                                <span class="font-semibold">{{ week.label }}</span>
                                <span class="text-muted-foreground">{{ week.phase.label }} · {{ week.dateRange }}</span>
                                <span v-if="week.number === currentWeek.number" class="text-primary font-medium">Day {{ currentWeekDaysIn }} · You are here</span>
                            </div>
                        </TooltipContent>
                    </Tooltip>

                    <!-- Dimming overlay (past weeks + progress within current week) -->
                    <div
                        class="absolute top-0 left-0 h-full pointer-events-none bg-foreground/45"
                        :style="{ width: progressPct + '%' }"
                    ></div>

                    <!-- Today label -->
                    <div
                        class="absolute top-0 z-10 pointer-events-none"
                        :style="{ left: progressPct + '%', transform: 'translateX(-50%) translateY(-100%)' }"
                    >
                        <span class="block px-2 py-0.5 rounded-full bg-foreground text-background text-[9px] font-bold whitespace-nowrap">
                            TODAY
                        </span>
                    </div>
                </div>

                <!-- Phase legend -->
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 mt-4 pt-4 border-t text-[10px] text-muted-foreground">
                    <span class="flex items-center gap-1.5">
                        <span class="size-2 rounded-sm" :class="weekPhases['add-drop'].color"></span>
                        Add / Drop
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="size-2 rounded-sm" :class="weekPhases['lecture'].color"></span>
                        Lecture
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="size-2 rounded-sm" :class="weekPhases['mid-term-exam'].color"></span>
                        Mid-Term Exam
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="size-2 rounded-sm" :class="weekPhases['mid-term-break'].color"></span>
                        Break
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="size-2 rounded-sm" :class="weekPhases['study-week'].color"></span>
                        Study Week
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="size-2 rounded-sm" :class="weekPhases['final-exam'].color"></span>
                        Final Exam
                    </span>
                </div>

                <!-- Today marker + progress summary -->
                <div class="flex items-center justify-between mt-3 text-xs">
                    <div class="flex items-center gap-2">
                        <CalendarDays class="size-3.5 text-muted-foreground" />
                        <span class="text-muted-foreground">
                            {{ semesterWeeks[0].dateRange.split(' - ')[0] }} → {{ semesterWeeks[semesterWeeks.length - 1].dateRange.split(' - ').pop() }}
                        </span>
                    </div>
                    <div class="flex items-center gap-2">
                        <Badge variant="secondary" class="text-[9px] font-bold uppercase tracking-wider">{{ currentWeek.phase.label }}</Badge>
                        <span class="font-semibold text-foreground tabular-nums">{{ Math.round(progressPct) }}%</span>
                        <span class="text-muted-foreground">· {{ weeksRemaining }} week{{ weeksRemaining === 1 ? '' : 's' }} left</span>
                    </div>
                </div>
            </TooltipProvider>
        </AppDataCard>

        <!-- Announcement Modal -->
        <Dialog v-model:open="isAnnouncementModalOpen">
            <DialogContent class="sm:max-w-[550px]">
                <DialogHeader>
                    <div class="flex items-center gap-2 mb-3">
                        <Badge variant="outline" class="text-[10px] uppercase tracking-wider px-1.5 h-5">{{ selectedAnnouncement?.category }}</Badge>
                        <Badge v-if="selectedAnnouncement?.isNew" variant="destructive" class="text-[10px] uppercase tracking-wider px-1.5 h-5">New</Badge>
                    </div>
                    <DialogTitle class="text-xl sm:text-2xl leading-tight">{{ selectedAnnouncement?.title }}</DialogTitle>
                    <DialogDescription class="flex items-center gap-1.5 mt-2">
                        <CalendarDays class="size-3.5" /> Published on {{ selectedAnnouncement?.date }}
                    </DialogDescription>
                </DialogHeader>
                <div class="py-4 text-sm leading-relaxed text-foreground/90 whitespace-pre-wrap">
                    {{ selectedAnnouncement?.content }}
                </div>
                <div class="flex justify-end pt-4 border-t mt-2">
                    <Button @click="isAnnouncementModalOpen = false">Close</Button>
                </div>
            </DialogContent>
        </Dialog>

    </StudentLayout>
</template>
