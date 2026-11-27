<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import StudentLayout from '@/Portals/eACADEMIC/Student/Layouts/StudentLayout.vue';
import { Card, CardContent } from '@/Shared/Components/ui/card';
import { AppDataCard } from '@/Shared/Components';
import { Table, TableHeader, TableRow, TableHead, TableBody, TableCell } from '@/Shared/Components/ui/table';
import { Badge } from '@/Shared/Components/ui/badge';
import { computed } from 'vue';
import { Button } from '@/Shared/Components/ui/button';
import { Tooltip, TooltipContent, TooltipProvider, TooltipTrigger } from '@/Shared/Components/ui/tooltip';
import { BarChart } from '@/Shared/Components/ui/chart-bar';
import { RadarChart } from '@/Shared/Components/ui/chart-radar';
import { LineChart } from '@/Shared/Components/ui/chart-line';

import { Activity, TrendingUp, Award, BookOpen, BarChart2, FileText, Download, Eye } from '@lucide/vue';

type PloScores = Record<number, number>;
type OBECourse = {
    code: string;
    name: string;
    section: string;
    kpi: number;
    plos: PloScores;
};
type OBEData = {
    advisor: string;
    courses: OBECourse[];
    averages: PloScores;
    cumulative: PloScores;
};

// Mock Data for Academic Performance Overview
// 20222023/2 is not in the supplied OBE transcript and is therefore omitted.
const semesters = [
    { session: '20232024', sem: '1', creditsCounted: 17, creditsObtained: 17, cumulativeCredits: 17, gpa: 2.67, cgpa: 2.67, status: 'GOOD STANDING' },
    { session: '20232024', sem: '2', creditsCounted: 16, creditsObtained: 16, cumulativeCredits: 33, gpa: 3.48, cgpa: 2.99, status: 'GOOD STANDING' },
    { session: '20232024', sem: '3', creditsCounted: 0, creditsObtained: 5, cumulativeCredits: 38, gpa: 0.00, cgpa: 2.99, status: 'GOOD STANDING' },
    { session: '20242025', sem: '1', creditsCounted: 15, creditsObtained: 15, cumulativeCredits: 53, gpa: 3.10, cgpa: 3.02, status: 'GOOD STANDING' },
    { session: '20242025', sem: '2', creditsCounted: 16, creditsObtained: 16, cumulativeCredits: 69, gpa: 3.75, cgpa: 3.15, status: 'DEAN\'S LIST' },
    { session: '20252026', sem: '1', creditsCounted: 16, creditsObtained: 16, cumulativeCredits: 85, gpa: 3.79, cgpa: 3.21, status: 'DEAN\'S LIST' },
];

import { ref } from 'vue';

const chartData = computed(() => semesters.map(s => ({
    name: `Sem ${s.sem}`,
    gpa: s.gpa,
    cgpa: s.cgpa
})));

const selectedOBESemester = ref<any>(null);

const toggleOBE = (sem: any) => {
    if (selectedOBESemester.value && selectedOBESemester.value.session === sem.session && selectedOBESemester.value.sem === sem.sem) {
        selectedOBESemester.value = null;
    } else {
        selectedOBESemester.value = sem;
    }
};

// === OBE attainment data (real transcript) ===
// Values are taken verbatim from the UTHM OBE Attainment report for
// DEMO-001 across the six semesters on file. The footer rows
// (AVERAGE PLO ATTAINMENT / CUMULATIVE AVERAGE PLO ATTAINMENT) are the
// authoritative numbers — the per-course PLO cells in each table are
// a representative subset of the semester's courses.
//
// Source: UTHM eACADEMIC — OBE Attainment reports (sessions 20232024
// through 20252026). 20222023/2 is not present in the transcript and
// has therefore been removed from the page-level summary table.

type SemesterKey = `${string}/${string}` // `${session}/${sem}`

const obeBySemester: Record<SemesterKey, OBEData> = {
    '20232024/1': {
        advisor: 'Dr. Rohaida Binti Mat Akir',
        courses: [
            { code: 'BEE30103', name: 'Engineering Management',                section: '3', kpi: 55, plos: { 9: 76.18, 10: 86.60 } },
            { code: 'BEJ10102', name: 'Computer Programming',                 section: '1', kpi: 55, plos: { 1: 72.17, 6: 90.00, 9: 100.00 } },
            { code: 'BEJ10702', name: 'Instrumentation and Measurement',       section: '1', kpi: 55, plos: { 1: 30.36, 7: 93.33, 10: 73.33 } },
            { code: 'BEJ20203', name: 'Signals and Systems',                  section: '2', kpi: 55, plos: { 1: 41.61, 2: 41.00, 6: 66.67, 9: 85.00 } },
            { code: 'BEJ20503', name: 'Control Systems',                      section: '2', kpi: 55, plos: { 1: 52.40, 6: 89.04, 8: 82.00 } },
            { code: 'BEJ20603', name: 'Power Systems',                        section: '1', kpi: 55, plos: { 1: 60.59, 7: 87.50, 11: 100.00 } },
            { code: 'BEJ30801', name: 'Electronic Engineering Laboratory III', section: '4', kpi: 55, plos: { 2: 72.75, 6: 72.00, 8: 69.00 } },
        ],
        averages:  { 1: 51.83, 2: 62.17, 3: 0,     4: 0,     5: 79.02, 6: 91.71, 7: 69.00, 8: 68.57, 9: 78.32, 10: 0,     11: 100.00 },
        cumulative: { 1: 55.78, 2: 62.17, 3: 0,     4: 0,     5: 84.19, 6: 88.13, 7: 81.53, 8: 78.00, 9: 87.30, 10: 0,     11: 96.47 },
    },
    '20232024/2': {
        advisor: 'Dr. Rohaida Binti Mat Akir',
        courses: [
            { code: 'BEE32302', name: 'Engineers and Society',                section: '1', kpi: 55, plos: { 6: 78.00, 8: 90.45, 9: 84.00 } },
            { code: 'BEE32402', name: 'Numerical Methods',                    section: '5', kpi: 55, plos: { 1: 69.54, 9: 70.00, 11: 70.00 } },
            { code: 'BEJ30303', name: 'Computer Architecture and Organization', section: '1', kpi: 55, plos: { 2: 70.20, 4: 90.40, 5: 100.00, 6: 100.00 } },
            { code: 'BEJ30403', name: 'Electronic Circuits Analysis and Design', section: '4', kpi: 55, plos: { 2: 64.16, 3: 81.83, 6: 92.57, 11: 88.57 } },
            { code: 'BEJ30503', name: 'Digital Design',                       section: '3', kpi: 55, plos: { 2: 65.83, 3: 56.83, 6: 56.00, 11: 50.00 } },
            { code: 'BEJ40401', name: 'Electronics Engineering Laboratory IV', section: '3', kpi: 55, plos: { 3: 80.83, 6: 75.00, 8: 93.33 } },
            { code: 'UHB20102', name: 'Essential Academic English',            section: '11', kpi: 55, plos: { 9: 80.00, 11: 68.00 } },
        ],
        averages:  { 1: 69.54, 2: 66.81, 3: 68.08, 4: 80.07, 5: 77.94, 6: 91.12, 7: 91.00, 8: 70.00, 9: 78.50, 10: 0,     11: 69.73 },
        cumulative: { 1: 57.13, 2: 65.82, 3: 68.08, 4: 80.07, 5: 82.92, 6: 89.73, 7: 84.24, 8: 77.60, 9: 81.62, 10: 0,     11: 78.15 },
    },
    '20232024/3': {
        advisor: 'Dr. Rohaida Binti Mat Akir',
        // Industrial Training — single course covering 5 credit hours, all
        // PLOs land at 100 except PLO 6 (85). Footer reports the semester
        // average computed across the whole transcript, hence PLOs 1–4 show
        // 0 (no courses assessed them) and the listed PLOs are unchanged
        // from the prior cumulative mean.
        courses: [
            { code: 'BEE32205', name: 'Industrial Training',                  section: '1', kpi: 55, plos: { 6: 85.00, 7: 100.00, 8: 100.00, 9: 100.00, 10: 85.00, 11: 100.00 } },
        ],
        averages:  { 1: 0,     2: 0,     3: 0,     4: 0,     5: 85.00, 6: 100.00, 7: 100.00, 8: 100.00, 9: 85.00, 10: 0,     11: 100.00 },
        cumulative: { 1: 57.13, 2: 65.82, 3: 68.08, 4: 80.07, 5: 83.03, 6: 90.86, 7: 85.29, 8: 78.66, 9: 82.45, 10: 0,     11: 81.56 },
    },
    '20242025/1': {
        advisor: 'Dr. Rohaida Binti Mat Akir',
        courses: [
            { code: 'BEE20303', name: 'Multivariable Calculus',                section: '4', kpi: 55, plos: { 1: 55.89, 6: 72.22, 9: 86.09 } },
            { code: 'BEJ30603', name: 'Digital Signal Processing',            section: '2', kpi: 55, plos: { 1: 58.17, 6: 80.00, 8: 90.00 } },
            { code: 'BEJ42103', name: 'Computer Networks',                    section: '1', kpi: 55, plos: { 2: 54.97, 4: 90.00, 6: 90.00, 9: 80.00 } },
            { code: 'BEJ42303', name: 'Software Engineering',                 section: '1', kpi: 55, plos: { 2: 57.81, 5: 63.33, 9: 81.82, 11: 88.89 } },
            { code: 'BEJ42803', name: 'Artificial Intelligence',              section: '1', kpi: 55, plos: { 2: 78.63, 4: 92.00, 6: 90.00, 8: 90.00 } },
        ],
        averages:  { 1: 57.17, 2: 64.95, 3: 0,     4: 71.47, 5: 80.95, 6: 0,     7: 90.00, 8: 83.65, 9: 0,     10: 0,     11: 88.89 },
        cumulative: { 1: 57.14, 2: 65.47, 3: 68.08, 4: 75.50, 5: 82.85, 6: 90.86, 7: 85.58, 8: 79.29, 9: 82.45, 10: 0,     11: 82.55 },
    },
    '20242025/2': {
        advisor: 'Dr. Rohaida Binti Mat Akir',
        courses: [
            { code: 'BEE40602', name: 'Final Year Project I',                  section: '3', kpi: 55, plos: { 1: 78.18, 2: 86.43, 4: 86.25, 5: 85.00, 7: 73.33, 8: 80.00, 9: 69.33 } },
            { code: 'BEE41303', name: 'HCIA Artificial Intelligence',          section: '1', kpi: 55, plos: { 2: 64.47, 4: 100.00, 5: 90.00, 7: 81.35 } },
            { code: 'BEJ20303', name: 'Electromagnetic Fields and Waves',      section: '2', kpi: 55, plos: { 1: 56.25, 6: 95.00, 7: 90.00 } },
            { code: 'BEJ32103', name: 'Data Structures and Algorithms',        section: '1', kpi: 55, plos: { 1: 71.32, 4: 98.75, 6: 60.00, 9: 100.00 } },
            { code: 'BEJ32202', name: 'Operating Systems',                    section: '1', kpi: 55, plos: { 1: 70.71, 4: 90.00, 9: 83.00, 10: 83.00 } },
            { code: 'BEJ42001', name: 'Computer Engineering Laboratory',       section: '1', kpi: 55, plos: { 3: 82.21, 4: 72.32, 5: 89.17, 8: 89.68 } },
            { code: 'UHB30102', name: 'English for Technical Purposes',       section: '22', kpi: 55, plos: { 9: 72.00, 10: 77.00 } },
        ],
        averages:  { 1: 66.70, 2: 68.62, 3: 82.21, 4: 89.45, 5: 88.35, 6: 90.00, 7: 80.30, 8: 83.21, 9: 74.19, 10: 0,     11: 0 },
        cumulative: { 1: 58.83, 2: 65.70, 3: 74.14, 4: 81.82, 5: 83.84, 6: 90.78, 7: 84.92, 8: 80.16, 9: 79.22, 10: 0,     11: 82.55 },
    },
    '20252026/1': {
        advisor: 'Dr. Rohaida Binti Mat Akir',
        // Final Year Project II — the OBE report lists BEE40704 twice (one
        // row with kpi=0 carries no marks). We merge them into a single
        // 4-credit course using the kpi=55 PLO scores.
        courses: [
            { code: 'BEE40704', name: 'Final Year Project II',                section: '1', kpi: 55, plos: { 1: 92.31, 2: 81.11, 3: 77.56, 4: 70.83, 5: 100.00 } },
            { code: 'BEE40803', name: 'Integrated Design Project',            section: '1', kpi: 55, plos: { 2: 91.39, 3: 87.67, 5: 70.00, 6: 85.21, 8: 91.88, 9: 90.00, 10: 67.50 } },
            { code: 'BEJ30203', name: 'Microprocessor and Microcontroller',   section: '1', kpi: 55, plos: { 2: 63.16, 3: 66.00, 5: 93.00, 11: 76.00 } },
            { code: 'BEJ42203', name: 'Embedded Systems Design',              section: '1', kpi: 55, plos: { 2: 69.27, 3: 95.00, 5: 100.00, 6: 100.00 } },
            { code: 'EEF40103', name: 'Introduction to Big Data',             section: '1', kpi: 55, plos: { 1: 94.00, 6: 70.00, 11: 85.50 } },
        ],
        averages:  { 1: 93.49, 2: 69.81, 3: 82.67, 4: 70.83, 5: 76.67, 6: 88.19, 7: 69.21, 8: 87.86, 9: 89.32, 10: 67.50, 11: 82.33 },
        cumulative: { 1: 59.99, 2: 66.81, 3: 77.11, 4: 81.29, 5: 82.68, 6: 90.26, 7: 83.44, 8: 80.55, 9: 79.75, 10: 67.50, 11: 82.49 },
    },
}

const getOBEDataForSemester = (session: string, sem: string): OBEData => {
    const key: SemesterKey = `${session}/${sem}`
    if (obeBySemester[key]) return obeBySemester[key]!
    // Fallback to the latest known semester if a key is missing.
    return obeBySemester['20252026/1']!
}

const selectedOBEData = computed(() => {
    if (!selectedOBESemester.value) return null;
    return getOBEDataForSemester(selectedOBESemester.value.session, selectedOBESemester.value.sem);
});

// Bar & Radar Chart Data mapping
const barChartData = computed(() => {
    const data = selectedOBEData.value;
    if (!data) return [];
    return Array.from({ length: 11 }, (_, i) => {
        const ploNum = i + 1;
        return {
            name: `PLO ${String(ploNum).padStart(2, '0')}`,
            'Current Semester': data.averages[ploNum] || 0,
            'All Semesters': data.cumulative[ploNum] || 0,
        };
    });
});

const radarChartData = computed(() => {
    const data = selectedOBEData.value;
    if (!data) return [];
    return Array.from({ length: 11 }, (_, i) => {
        const ploNum = i + 1;
        return {
            name: `PLO ${String(ploNum).padStart(2, '0')}`,
            'Current Semester': data.averages[ploNum] || 0,
            'All Semesters': data.cumulative[ploNum] || 0,
        };
    });
});

const totalCredits = computed(() => semesters[semesters.length - 1]!.cumulativeCredits);
const currentCGPA = computed(() => semesters[semesters.length - 1]!.cgpa);
const highestGPA = computed(() => Math.max(...semesters.map(s => s.gpa)));

const getCoursePloScore = (course: OBECourse, plo: number) => course.plos[plo];



const getStatusColor = (status: string) => {
    if (status === 'DEAN\'S LIST') return 'bg-amber-100 text-amber-700 border-amber-200';
    if (status === 'GOOD STANDING') return 'bg-emerald-50 text-emerald-600 border-emerald-200';
    return 'bg-muted text-muted-foreground';
};
</script>

<template>
    <StudentLayout title="Academic Performance" eyebrow="Examination">
        <Head title="Performance Overview" />

        <div class="mx-auto space-y-8 animate-in fade-in slide-in-from-bottom-4 duration-500">
            
            <!-- Header Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <Card class="shadow-sm border-primary/10">
                    <CardContent class="p-6 flex items-center gap-4">
                        <div class="p-3 bg-primary/10 rounded-full text-primary shrink-0">
                            <TrendingUp class="w-6 h-6" />
                        </div>
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Current CGPA</p>
                            <h3 class="text-3xl font-bold tabular-nums text-foreground">{{ currentCGPA.toFixed(2) }}</h3>
                        </div>
                    </CardContent>
                </Card>

                <Card class="shadow-sm border-primary/10">
                    <CardContent class="p-6 flex items-center gap-4">
                        <div class="p-3 bg-blue-100 rounded-full text-blue-600 shrink-0">
                            <Activity class="w-6 h-6" />
                        </div>
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Highest GPA</p>
                            <h3 class="text-3xl font-bold tabular-nums text-foreground">{{ highestGPA.toFixed(2) }}</h3>
                        </div>
                    </CardContent>
                </Card>

                <Card class="shadow-sm border-primary/10">
                    <CardContent class="p-6 flex items-center gap-4">
                        <div class="p-3 bg-emerald-100 rounded-full text-emerald-600 shrink-0">
                            <BookOpen class="w-6 h-6" />
                        </div>
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Total Credits Earned</p>
                            <h3 class="text-3xl font-bold tabular-nums text-foreground">{{ totalCredits }}</h3>
                        </div>
                    </CardContent>
                </Card>

                <Card class="shadow-sm border-primary/10">
                    <CardContent class="p-6 flex items-center gap-4">
                        <div class="p-3 bg-amber-100 rounded-full text-amber-600 shrink-0">
                            <Award class="w-6 h-6" />
                        </div>
                        <div>
                            <p class="text-sm font-medium text-muted-foreground">Dean's List Awards</p>
                            <h3 class="text-3xl font-bold tabular-nums text-foreground">{{ semesters.filter(s => s.status === 'DEAN\'S LIST').length }}</h3>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Performance Chart -->
            <AppDataCard title="GPA / CGPA Trend Analysis" icon="activity" variant="section">
                <LineChart
                    :data="chartData"
                    index="name"
                    :categories="['gpa', 'cgpa']"
                    :colors="['#2563eb', '#0ea5e9']"
                    :y-formatter="(tick) => typeof tick === 'number' ? tick.toFixed(2) : ''"
                />
            </AppDataCard>

            <!-- Semester Breakdown Table -->
            <AppDataCard title="Summary of Academic Accomplishment" icon="book" variant="section">
                <Table class="text-sm">
                        <TableHeader>
                            <TableRow class="bg-muted/50">
                                <TableHead rowspan="2" class="w-[50px] text-center font-bold align-middle">NO.</TableHead>
                                <TableHead rowspan="2" class="font-bold align-middle">SESSION</TableHead>
                                <TableHead rowspan="2" class="text-center font-bold align-middle">SEM</TableHead>
                                <TableHead colspan="3" class="text-center font-bold text-primary uppercase tracking-wider text-[11px]">Credits Overview</TableHead>
                                <TableHead colspan="2" class="text-center font-bold text-primary uppercase tracking-wider text-[11px]">Academic Grade</TableHead>
                                <TableHead rowspan="2" class="text-center font-bold align-middle w-[150px]">STATUS</TableHead>
                                <TableHead rowspan="2" class="text-center font-bold align-middle w-[140px]">OBE ATTAINMENT</TableHead>
                            </TableRow>
                            <TableRow class="bg-muted/20">
                                <TableHead class="text-center font-bold text-xs text-muted-foreground h-8">COUNTED</TableHead>
                                <TableHead class="text-center font-bold text-xs text-muted-foreground h-8">OBTAINED</TableHead>
                                <TableHead class="text-center font-bold text-xs text-muted-foreground h-8">CUMULATIVE</TableHead>
                                <TableHead class="text-center font-bold text-xs text-muted-foreground h-8">GPA</TableHead>
                                <TableHead class="text-center font-bold text-xs text-muted-foreground h-8">CGPA</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow 
                                v-for="(sem, index) in semesters" 
                                :key="index" 
                                class="hover:bg-muted/30 transition-colors"
                                :class="selectedOBESemester && selectedOBESemester.session === sem.session && selectedOBESemester.sem === sem.sem ? 'bg-primary/5 hover:bg-primary/5 border-l-4 border-l-primary' : ''"
                            >
                                <TableCell class="text-center tabular-nums text-muted-foreground">{{ index + 1 }}</TableCell>
                                <TableCell class="font-bold tracking-wide text-foreground">{{ sem.session }}</TableCell>
                                <TableCell class="text-center tabular-nums font-medium text-foreground">{{ sem.sem }}</TableCell>
                                
                                <TableCell class="text-center tabular-nums text-foreground">{{ sem.creditsCounted }}</TableCell>
                                <TableCell class="text-center tabular-nums text-foreground">{{ sem.creditsObtained }}</TableCell>
                                <TableCell class="text-center tabular-nums font-bold text-primary">{{ sem.cumulativeCredits }}</TableCell>
                                
                                <TableCell class="text-center tabular-nums font-bold text-foreground" :class="sem.gpa === 0 ? 'text-muted-foreground font-normal' : ''">{{ sem.gpa.toFixed(2) }}</TableCell>
                                <TableCell class="text-center tabular-nums text-blue-600 font-bold">{{ sem.cgpa.toFixed(2) }}</TableCell>
                                
                                <TableCell class="text-center">
                                    <Badge variant="outline" class="uppercase font-bold tracking-wider text-[10px]" :class="getStatusColor(sem.status)">
                                        {{ sem.status }}
                                    </Badge>
                                </TableCell>
                                
                                <TableCell class="text-center">
                                    <TooltipProvider :delay-duration="100">
                                        <div class="flex items-center justify-center">
                                            <Tooltip>
                                                <TooltipTrigger asChild>
                                                    <Button 
                                                        variant="ghost" 
                                                        size="icon" 
                                                        class="h-8 w-8 transition-colors"
                                                        :class="selectedOBESemester && selectedOBESemester.session === sem.session && selectedOBESemester.sem === sem.sem ? 'text-primary bg-primary/10' : 'text-muted-foreground hover:text-primary'"
                                                        @click="toggleOBE(sem)"
                                                    >
                                                        <BarChart2 class="w-5 h-5" />
                                                    </Button>
                                                </TooltipTrigger>
                                                <TooltipContent>View OBE Attainment</TooltipContent>
                                            </Tooltip>
                                        </div>
                                    </TooltipProvider>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
            </AppDataCard>

            <!-- Outcome Based Education (OBE) Attainment Section -->
            <div v-if="selectedOBESemester && selectedOBEData" class="space-y-6 animate-in fade-in slide-in-from-bottom-4 duration-500">
                <AppDataCard title="Outcome Based Education (OBE) Attainment" icon="activity" variant="section" class="shadow-sm border-primary/20">
                    <template #actions>
                        <Badge variant="secondary" class="bg-primary/10 text-primary border-primary/20 uppercase font-bold text-[11px] tracking-wider">
                            Active Overview
                        </Badge>
                    </template>
                    <div class="space-y-8">

                        <!-- Student & Advisor Information Grid -->
                        <div class="grid grid-cols-1 xl:grid-cols-2 gap-x-12 gap-y-6 text-sm">
                            <!-- Left Column -->
                            <div class="grid grid-cols-[140px_1fr] sm:grid-cols-[160px_1fr] gap-x-4 gap-y-3 items-center">
                                <div class="text-muted-foreground">Student Name</div>
                                <div class="font-medium text-foreground uppercase">DEMO STUDENT</div>
                                
                                <div class="text-muted-foreground">Matric Number</div>
                                <div class="font-medium text-foreground uppercase">DEMO-001</div>
                                
                                <div class="text-muted-foreground">IC / Passport</div>
                                <div class="font-medium text-foreground">DEMO-ID-001</div>
                            </div>

                            <!-- Right Column -->
                            <div class="grid grid-cols-[140px_1fr] sm:grid-cols-[160px_1fr] gap-x-4 gap-y-3 items-center">
                                <div class="text-muted-foreground">Programme</div>
                                <div class="font-medium text-foreground uppercase">BEJ - Bachelor of Electronic Engineering with Honours</div>
                                
                                <div class="text-muted-foreground">Faculty</div>
                                <div class="font-medium text-foreground uppercase">E - Faculty of Electrical and Electronic Engineering</div>
                                
                                <div class="text-muted-foreground">Academic Advisor</div>
                                <div class="font-medium text-foreground">{{ selectedOBEData.advisor }}</div>
                            </div>
                        </div>

                        <!-- PLO Course Attainment Table -->
                        <div class="border rounded-lg overflow-hidden">
                            <div class="overflow-x-auto">
                                <Table class="text-sm min-w-[860px]">
                                    <TableHeader>
                                        <TableRow class="bg-muted/50 border-b">
                                            <TableHead rowspan="2" class="w-[88px] font-bold align-middle">COURSE CODE</TableHead>
                                            <TableHead rowspan="2" class="font-bold align-middle min-w-[150px]">COURSE NAME</TableHead>
                                            <TableHead rowspan="2" class="text-center font-bold align-middle w-[44px]">SEC</TableHead>
                                            <TableHead rowspan="2" class="text-center font-bold align-middle w-[48px]">KPI</TableHead>
                                            <TableHead colspan="11" class="text-center font-bold text-primary uppercase tracking-wider text-[11px] h-8 bg-muted/30">PLO CODE</TableHead>
                                        </TableRow>
                                        <TableRow class="bg-muted/10">
                                            <TableHead v-for="i in 11" :key="i" class="text-center font-bold text-xs text-muted-foreground w-[44px] h-8">{{ i }}</TableHead>
                                        </TableRow>
                                    </TableHeader>
                                    <TableBody>
                                        <TableRow v-for="(course, idx) in selectedOBEData.courses" :key="idx" class="hover:bg-muted/20">
                                            <TableCell class="font-bold text-primary text-sm">{{ course.code }}</TableCell>
                                            <TableCell class="font-medium text-foreground text-sm">{{ course.name }}</TableCell>
                                            <TableCell class="text-center font-semibold text-sm">{{ course.section }}</TableCell>
                                            <TableCell class="text-center font-semibold text-muted-foreground text-sm">{{ course.kpi }}</TableCell>

                                            <!-- PLO scores 1 to 11 -->
                                            <TableCell v-for="plo in 11" :key="plo" class="text-center tabular-nums text-sm px-1">
                                                <span
                                                    v-if="getCoursePloScore(course, plo) !== undefined"
                                                    :class="(getCoursePloScore(course, plo) ?? 0) < course.kpi ? 'text-rose-600 font-bold bg-rose-50 px-1.5 py-0.5 rounded' : 'text-foreground font-semibold'"
                                                >
                                                    {{ getCoursePloScore(course, plo)?.toFixed(2) }}
                                                </span>
                                                <span v-else class="text-muted-foreground/50">&mdash;</span>
                                            </TableCell>
                                        </TableRow>

                                        <!-- Averages Row -->
                                        <TableRow class="bg-primary/[0.02] border-t-2 font-semibold">
                                            <TableCell colspan="4" class="text-primary font-bold text-sm">AVERAGE PLO ATTAINMENT - This Semester</TableCell>
                                            <TableCell v-for="plo in 11" :key="'avg-'+plo" class="text-center tabular-nums font-bold text-primary text-sm px-1">
                                                <span v-if="selectedOBEData.averages[plo as keyof typeof selectedOBEData.averages] > 0">
                                                    {{ selectedOBEData.averages[plo as keyof typeof selectedOBEData.averages].toFixed(2) }}
                                                </span>
                                                <span v-else class="text-muted-foreground/60 font-normal">0.00</span>
                                            </TableCell>
                                        </TableRow>

                                        <!-- Cumulative Row -->
                                        <TableRow class="bg-primary/5 font-semibold">
                                            <TableCell colspan="4" class="text-primary font-bold text-sm">CUMULATIVE AVERAGE PLO ATTAINMENT - All Semester</TableCell>
                                            <TableCell v-for="plo in 11" :key="'cum-'+plo" class="text-center tabular-nums font-bold text-primary text-sm px-1">
                                                <span v-if="selectedOBEData.cumulative[plo as keyof typeof selectedOBEData.cumulative] > 0">
                                                    {{ selectedOBEData.cumulative[plo as keyof typeof selectedOBEData.cumulative].toFixed(2) }}
                                                </span>
                                                <span v-else class="text-muted-foreground/60 font-normal">0.00</span>
                                            </TableCell>
                                        </TableRow>
                                    </TableBody>
                                </Table>
                            </div>
                        </div>

                        <!-- Graphical Attainment (Bar & Radar Charts) -->
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 pt-4">

                            <!-- Bar Chart Card -->
                            <AppDataCard title="Average PLO Attainment (Bar Chart)" icon="activity" class="shadow-sm border border-muted bg-card">
                                <BarChart
                                    :data="barChartData"
                                    index="name"
                                    :categories="['Current Semester', 'All Semesters']"
                                    :colors="['#2563eb', '#0ea5e9']"
                                    :y-formatter="(val) => `${val}%`"
                                    class="h-[300px]"
                                />
                            </AppDataCard>

                            <!-- Radar/Spiderweb Chart Card -->
                            <AppDataCard title="Average PLO Attainment (Spiderweb)" icon="activity" class="shadow-sm border border-muted bg-card">
                                <RadarChart
                                    :data="radarChartData"
                                    index="name"
                                    :categories="['Current Semester', 'All Semesters']"
                                    :colors="['#2563eb', '#0ea5e9']"
                                    class="h-[300px]"
                                />
                            </AppDataCard>

                        </div>

                    </div>
                </AppDataCard>
            </div>

        </div>
    </StudentLayout>
</template>
