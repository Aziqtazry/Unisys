<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import StudentLayout from '../../Layouts/StudentLayout.vue';
import { Card, CardContent } from '@/Shared/Components/ui/card';
import { AppDataCard } from '@/Shared/Components';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/Shared/Components/ui/table';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/Shared/Components/ui/select';
import { Badge } from '@/Shared/Components/ui/badge';
import { GraduationCap, Award, BookOpen, Clock } from '@lucide/vue';
import { ref, computed } from 'vue';

const selectedSemester = ref('2023/2024 (Sem 2)');

const dataBySemester: Record<string, any> = {
    '2023/2024 (Sem 2)': {
        gpa: '3.64',
        cgpa: '3.75',
        cgpaChange: '+0.05 from last semester',
        cgpaChangeColor: 'text-emerald-500',
        attempted: 15,
        earned: 45,
        results: [
            { code: 'CSC1024', name: 'Programming Fundamentals', section: '01', credits: 4, attendance: '95', warningLetter: '-', continuous: '45/50', final: '40/50', grade: 'A', status: 'PASS', lecturer: 'Dr. Ahmad bin Sulaiman' },
            { code: 'MAT1013', name: 'Discrete Mathematics', section: '02', credits: 3, attendance: '88', warningLetter: '-', continuous: '38/50', final: '42/50', grade: 'A-', status: 'PASS', lecturer: 'Prof. Madya Dr. Salmah binti Ali' },
            { code: 'ENG1012', name: 'English for Academic Purposes', section: '01', credits: 2, attendance: '100', warningLetter: '-', continuous: '40/50', final: '35/50', grade: 'B+', status: 'PASS', lecturer: 'Mr. David Lee' },
            { code: 'MPU3113', name: 'Hubungan Etnik', section: '05', credits: 3, attendance: '92', warningLetter: '-', continuous: '48/50', final: '38/50', grade: 'A', status: 'PASS', lecturer: 'Ustaz Ramli bin Hassan' },
            { code: 'CSC1033', name: 'Computer Architecture', section: '01', credits: 3, attendance: '75', warningLetter: '1', continuous: '35/50', final: '35/50', grade: 'B', status: 'PASS', lecturer: 'Dr. Wong Wei Kit' },
        ]
    },
    '2023/2024 (Sem 1)': {
        gpa: '3.80',
        cgpa: '3.70',
        cgpaChange: '+0.10 from last semester',
        cgpaChangeColor: 'text-emerald-500',
        attempted: 16,
        earned: 30,
        results: [
            { code: 'CSC1014', name: 'Introduction to IT', section: '01', credits: 4, attendance: '100', warningLetter: '-', continuous: '42/50', final: '45/50', grade: 'A', status: 'PASS', lecturer: 'Ts. Khairul Anuar' },
            { code: 'MAT1003', name: 'Calculus I', section: '03', credits: 3, attendance: '90', warningLetter: '-', continuous: '40/50', final: '48/50', grade: 'A', status: 'PASS', lecturer: 'Prof. Madya Dr. Salmah binti Ali' },
            { code: 'ENG1002', name: 'Basic English', section: '02', credits: 2, attendance: '85', warningLetter: '-', continuous: '35/50', final: '42/50', grade: 'A-', status: 'PASS', lecturer: 'Mrs. Sarah Othman' },
            { code: 'MPU3123', name: 'Tamadun Islam dan Tamadun Asia', section: '04', credits: 3, attendance: '95', warningLetter: '-', continuous: '46/50', final: '44/50', grade: 'A', status: 'PASS', lecturer: 'Ustaz Ramli bin Hassan' },
            { code: 'CSC1023', name: 'Logic Design', section: '01', credits: 4, attendance: '92', warningLetter: '-', continuous: '40/50', final: '38/50', grade: 'B+', status: 'PASS', lecturer: 'Dr. Wong Wei Kit' },
        ]
    },
    '2022/2023 (Sem 2)': {
        gpa: '3.50',
        cgpa: '3.60',
        cgpaChange: 'Initial semester',
        cgpaChangeColor: 'text-muted-foreground',
        attempted: 14,
        earned: 14,
        results: [
            { code: 'MAT0014', name: 'Foundation Mathematics', section: '01', credits: 4, attendance: '98', warningLetter: '-', continuous: '38/50', final: '40/50', grade: 'B+', status: 'PASS', lecturer: 'Mr. Tan Chee Keong' },
            { code: 'PHY0014', name: 'Foundation Physics', section: '01', credits: 4, attendance: '80', warningLetter: '1', continuous: '40/50', final: '45/50', grade: 'A-', status: 'PASS', lecturer: 'Dr. Azman Hashim' },
            { code: 'ENG0012', name: 'Foundation English', section: '02', credits: 2, attendance: '100', warningLetter: '-', continuous: '35/50', final: '38/50', grade: 'B', status: 'PASS', lecturer: 'Mrs. Sarah Othman' },
            { code: 'CHM0014', name: 'Foundation Chemistry', section: '01', credits: 4, attendance: '95', warningLetter: '-', continuous: '45/50', final: '45/50', grade: 'A', status: 'PASS', lecturer: 'Dr. Nurul Izzati' },
        ]
    }
};

const selectedCourse = ref<any>(null);
const selectedSection = ref<'assessment' | 'attendance' | 'warning' | null>(null);

const toggleSection = (course: any, section: 'assessment' | 'attendance' | 'warning') => {
    if (selectedCourse.value?.code === course.code && selectedSection.value === section) {
        selectedCourse.value = null; // Toggle closed
        selectedSection.value = null;
    } else {
        selectedCourse.value = course; // Expand
        selectedSection.value = section;
    }
};

const formattedSemesterName = computed(() => {
    if (!selectedSemester.value) return '';
    return selectedSemester.value.replace('/', '').replace(' (Sem ', ' Semester ').replace(')', '');
});

const currentData = computed(() => dataBySemester[selectedSemester.value]);
</script>

<template>
    <StudentLayout title="Examination Result" eyebrow="Examination">
        <Head title="Examination Result" />

        <div class="mx-auto space-y-6">
            <!-- Header & Filter -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                
                <div class="w-full sm:w-64">
                    <Select v-model="selectedSemester">
                        <SelectTrigger>
                            <SelectValue placeholder="Select Semester" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="2023/2024 (Sem 2)">2023/2024 (Semester 2)</SelectItem>
                            <SelectItem value="2023/2024 (Sem 1)">2023/2024 (Semester 1)</SelectItem>
                            <SelectItem value="2022/2023 (Sem 2)">2022/2023 (Semester 2)</SelectItem>
                        </SelectContent>
                    </Select>
                </div>
            </div>

            <!-- KPI Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <Card>
                    <CardContent class="p-6">
                        <div class="flex items-center justify-between space-y-0 pb-2">
                            <p class="text-sm font-medium">Semester GPA</p>
                            <Award class="size-4 text-muted-foreground" />
                        </div>
                        <div class="text-2xl font-bold">{{ currentData.gpa }}</div>
                        <p class="text-xs text-muted-foreground">For {{ selectedSemester }}</p>
                    </CardContent>
                </Card>
                <Card>
                    <CardContent class="p-6">
                        <div class="flex items-center justify-between space-y-0 pb-2">
                            <p class="text-sm font-medium">Overall CGPA</p>
                            <GraduationCap class="size-4 text-muted-foreground" />
                        </div>
                        <div class="text-2xl font-bold text-primary">{{ currentData.cgpa }}</div>
                        <p class="text-xs font-medium" :class="currentData.cgpaChangeColor">{{ currentData.cgpaChange }}</p>
                    </CardContent>
                </Card>
                <Card>
                    <CardContent class="p-6">
                        <div class="flex items-center justify-between space-y-0 pb-2">
                            <p class="text-sm font-medium">Credits Attempted</p>
                            <BookOpen class="size-4 text-muted-foreground" />
                        </div>
                        <div class="text-2xl font-bold">{{ currentData.attempted }}</div>
                        <p class="text-xs text-muted-foreground">Current Semester</p>
                    </CardContent>
                </Card>
                <Card>
                    <CardContent class="p-6">
                        <div class="flex items-center justify-between space-y-0 pb-2">
                            <p class="text-sm font-medium">Credits Earned</p>
                            <Clock class="size-4 text-muted-foreground" />
                        </div>
                        <div class="text-2xl font-bold">{{ currentData.earned }}</div>
                        <p class="text-xs text-muted-foreground">Total Cumulative</p>
                    </CardContent>
                </Card>
            </div>

            <!-- Grades Table -->
            <AppDataCard title="Examination Results" icon="file" variant="section">
                <div class="rounded-xl border bg-background overflow-hidden mb-6 shadow-sm">
                        <Table>
                            <TableHeader>
                                <TableRow class="bg-muted/50 border-b">
                                    <TableHead rowspan="2" class="align-middle border-r">COURSE</TableHead>
                                    <TableHead rowspan="2" class="align-middle text-center border-r w-[100px]">SECTION</TableHead>
                                    <TableHead rowspan="2" class="align-middle text-center border-r w-[100px]">CREDIT</TableHead>
                                    <TableHead colspan="2" class="text-center border-r font-bold text-primary align-middle group cursor-help" title="Click on attendance values below to see details">
                                        <div>ATTENDANCE SYSTEM</div>
                                        <div class="text-[10px] font-normal text-primary/70 uppercase tracking-wider mt-0.5 group-hover:text-primary transition-colors">(Click values for details)</div>
                                    </TableHead>
                                    <TableHead colspan="2" class="text-center border-r font-bold text-primary align-middle group cursor-help" title="Click on assessment marks below to see details">
                                        <div>ASSESSMENT</div>
                                        <div class="text-[10px] font-normal text-primary/70 uppercase tracking-wider mt-0.5 group-hover:text-primary transition-colors">(Click values for details)</div>
                                    </TableHead>
                                    <TableHead rowspan="2" class="align-middle text-center border-r w-[100px]">GRADE</TableHead>
                                    <TableHead rowspan="2" class="align-middle text-center w-[100px]">STATUS</TableHead>
                                </TableRow>
                                <TableRow class="bg-muted/50">
                                    <TableHead class="text-center border-r w-[120px]">ATTENDANCE</TableHead>
                                    <TableHead class="text-center border-r w-[120px]">WARNINGS</TableHead>
                                    <TableHead class="text-center border-r w-[120px]">CONTINUOUS</TableHead>
                                    <TableHead class="text-center border-r w-[120px]">FINAL</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <template v-for="result in currentData.results" :key="result.code">
                                    <TableRow class="transition-colors" :class="{ 'bg-muted/20': selectedCourse?.code === result.code }">
                                        <TableCell class="border-r">
                                            <div class="font-medium">{{ result.name }}</div>
                                            <div class="text-xs text-muted-foreground">{{ result.code }}</div>
                                        </TableCell>
                                        <TableCell class="text-center border-r">{{ result.section }}</TableCell>
                                        <TableCell class="text-center border-r">{{ result.credits }}</TableCell>
                                        
                                        <TableCell 
                                            class="text-center border-r cursor-pointer hover:bg-muted/50 transition-all relative group" 
                                            :class="[(selectedCourse?.code === result.code && selectedSection === 'attendance') ? 'bg-muted/50 ring-1 ring-inset ring-primary/20' : '', Number(result.attendance) >= 80 ? 'text-foreground' : 'text-destructive font-medium']"
                                            @click="toggleSection(result, 'attendance')"
                                        >
                                            <span class="border-b border-dashed border-transparent group-hover:border-primary/50">{{ result.attendance }}%</span>
                                        </TableCell>
                                        <TableCell 
                                            class="text-center border-r cursor-pointer hover:bg-muted/50 transition-all group"
                                            :class="{ 'bg-muted/50 ring-1 ring-inset ring-primary/20': selectedCourse?.code === result.code && selectedSection === 'warning' }"
                                            @click="toggleSection(result, 'warning')"
                                        >
                                            <span class="border-b border-dashed border-transparent group-hover:border-primary/50" :class="result.warningLetter !== '-' ? 'text-destructive font-bold' : 'text-muted-foreground'">
                                                {{ result.warningLetter }}
                                            </span>
                                        </TableCell>

                                        <!-- Assessment Clickable Area -->
                                        <TableCell 
                                            class="text-center text-sm border-r cursor-pointer hover:bg-muted/50 transition-all group"
                                            :class="{ 'bg-muted/50 ring-1 ring-inset ring-primary/20': selectedCourse?.code === result.code && selectedSection === 'assessment' }"
                                            @click="toggleSection(result, 'assessment')"
                                        >
                                            <span class="border-b border-dashed border-transparent group-hover:border-primary/50">{{ result.continuous }}</span>
                                        </TableCell>
                                        <TableCell 
                                            class="text-center text-sm border-r cursor-pointer hover:bg-muted/50 transition-all group"
                                            :class="{ 'bg-muted/50 ring-1 ring-inset ring-primary/20': selectedCourse?.code === result.code && selectedSection === 'assessment' }"
                                            @click="toggleSection(result, 'assessment')"
                                        >
                                            <span class="border-b border-dashed border-transparent group-hover:border-primary/50">{{ result.final }}</span>
                                        </TableCell>

                                        <TableCell class="text-center font-bold border-r">{{ result.grade }}</TableCell>
                                        <TableCell class="text-center font-medium text-emerald-600">{{ result.status }}</TableCell>
                                    </TableRow>
                                </template>
                            </TableBody>
                        </Table>
                    </div>

                    <div class="mt-4 flex justify-end">
                        <Badge variant="secondary" class="text-xs font-normal">Official Result Slip will be released 2 weeks after final exam.</Badge>
                </div>
            </AppDataCard>

            <!-- Assessment Performance Details Below -->
            <AppDataCard v-if="selectedCourse && selectedSection === 'assessment'" icon="file" class="mt-8 shadow-sm border-primary/20 animate-in fade-in slide-in-from-bottom-4 duration-500">
                <template #title>
                    <span class="text-primary">Assessment Performance for {{ selectedCourse.code }}</span>
                </template>
                <template #actions>
                    <div class="text-right">
                        <h4 class="font-bold text-lg">{{ selectedCourse.name }}</h4>
                        <p class="text-sm text-muted-foreground mt-1">Section: {{ selectedCourse.section }} &bull; Credits: {{ selectedCourse.credits }}</p>
                        <p class="text-sm text-muted-foreground">Lecturer: <span class="font-medium text-foreground">{{ selectedCourse.lecturer }}</span></p>
                    </div>
                </template>
                <div class="overflow-x-auto">
                        <Table class="text-sm">
                            <TableHeader>
                                <TableRow class="bg-muted/30">
                                    <TableHead class="pl-6">ASSESSMENT NAME</TableHead>
                                    <TableHead class="text-center">METHOD</TableHead>
                                    <TableHead class="text-center">TYPE</TableHead>
                                    <TableHead class="text-center">MARK</TableHead>
                                    <TableHead class="text-center">FULLMARK</TableHead>
                                    <TableHead class="text-center">PERCENTAGE</TableHead>
                                    <TableHead class="text-right pr-6">TOTAL (%)</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow>
                                    <TableCell class="font-medium pl-6">Quiz 1</TableCell>
                                    <TableCell class="text-center">Online</TableCell>
                                    <TableCell class="text-center">Continuous</TableCell>
                                    <TableCell class="text-center">8</TableCell>
                                    <TableCell class="text-center">10</TableCell>
                                    <TableCell class="text-center">80%</TableCell>
                                    <TableCell class="text-right pr-6 font-medium text-primary">8.00%</TableCell>
                                </TableRow>
                                <TableRow>
                                    <TableCell class="font-medium pl-6">Midterm Exam</TableCell>
                                    <TableCell class="text-center">Written</TableCell>
                                    <TableCell class="text-center">Continuous</TableCell>
                                    <TableCell class="text-center">40</TableCell>
                                    <TableCell class="text-center">50</TableCell>
                                    <TableCell class="text-center">80%</TableCell>
                                    <TableCell class="text-right pr-6 font-medium text-primary">20.00%</TableCell>
                                </TableRow>
                                <TableRow>
                                    <TableCell class="font-medium pl-6">Assignment 1</TableCell>
                                    <TableCell class="text-center">Practical</TableCell>
                                    <TableCell class="text-center">Continuous</TableCell>
                                    <TableCell class="text-center">85</TableCell>
                                    <TableCell class="text-center">100</TableCell>
                                    <TableCell class="text-center">85%</TableCell>
                                    <TableCell class="text-right pr-6 font-medium text-primary">17.00%</TableCell>
                                </TableRow>
                                <TableRow>
                                    <TableCell class="font-medium pl-6">Final Exam</TableCell>
                                    <TableCell class="text-center">Written</TableCell>
                                    <TableCell class="text-center">Final</TableCell>
                                    <TableCell class="text-center">80</TableCell>
                                    <TableCell class="text-center">100</TableCell>
                                    <TableCell class="text-center">80%</TableCell>
                                    <TableCell class="text-right pr-6 font-medium text-primary">40.00%</TableCell>
                                </TableRow>
                                <TableRow class="bg-primary/5 border-t-2">
                                    <TableCell colspan="6" class="font-bold text-primary text-right pb-4 pt-4">OVERALL TOTAL</TableCell>
                                    <TableCell class="text-right pr-6 pb-4 pt-4 font-bold text-primary text-lg">85.00%</TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>
                    </div>
            </AppDataCard>

            <!-- Attendance Report Details Below -->
            <AppDataCard v-if="selectedCourse && selectedSection === 'attendance'" icon="activity" class="mt-8 shadow-sm border-primary/20 animate-in fade-in slide-in-from-bottom-4 duration-500">
                <template #title>
                    <span class="text-primary">Attendance Report for {{ selectedCourse.code }}</span>
                </template>
                <template #actions>
                    <div class="text-right">
                        <h4 class="font-bold text-lg">{{ selectedCourse.name }}</h4>
                        <p class="text-sm text-muted-foreground mt-1">Section: {{ selectedCourse.section }} &bull; Credits: {{ selectedCourse.credits }}</p>
                        <p class="text-sm text-muted-foreground">Lecturer: <span class="font-medium text-foreground">{{ selectedCourse.lecturer }}</span></p>
                    </div>
                </template>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div class="rounded-xl border bg-card p-4 text-center shadow-sm">
                            <h5 class="text-sm font-medium text-muted-foreground uppercase tracking-wider mb-2">Total Classes</h5>
                            <p class="text-3xl font-bold text-primary">14</p>
                        </div>
                        <div class="rounded-xl border bg-card p-4 text-center shadow-sm">
                            <h5 class="text-sm font-medium text-muted-foreground uppercase tracking-wider mb-2">Attended</h5>
                            <p class="text-3xl font-bold" :class="Number(selectedCourse.attendance) >= 80 ? 'text-emerald-600' : 'text-destructive'">{{ Math.round(14 * (parseInt(selectedCourse.attendance)/100)) }}</p>
                        </div>
                        <div class="rounded-xl border bg-card p-4 text-center relative overflow-hidden shadow-sm">
                            <h5 class="text-sm font-medium text-muted-foreground uppercase tracking-wider mb-2">Attendance Rate</h5>
                            <p class="text-3xl font-bold" :class="Number(selectedCourse.attendance) >= 80 ? 'text-primary' : 'text-destructive'">{{ selectedCourse.attendance }}%</p>
                            <div class="absolute bottom-0 left-0 h-1 bg-primary" :style="{ width: selectedCourse.attendance + '%' }" :class="Number(selectedCourse.attendance) >= 80 ? 'bg-primary' : 'bg-destructive'"></div>
                        </div>
                    </div>

                    <div class="rounded-xl border bg-background overflow-hidden shadow-sm">
                        <Table class="text-sm">
                            <TableHeader>
                                <TableRow class="bg-muted/50">
                                    <TableHead class="w-[60px] text-center font-bold">NO.</TableHead>
                                    <TableHead class="w-[140px] text-center font-bold">DATE</TableHead>
                                    <TableHead class="text-center font-bold">CLASS TYPE</TableHead>
                                    <TableHead class="text-center w-[100px] font-bold">START</TableHead>
                                    <TableHead class="text-center w-[100px] font-bold">END</TableHead>
                                    <TableHead class="w-[120px] text-center font-bold">STATUS</TableHead>
                                    <TableHead class="font-bold">REMARK</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow class="hover:bg-muted/30">
                                    <TableCell class="text-center">1</TableCell>
                                    <TableCell class="text-center">12 Mar 2024</TableCell>
                                    <TableCell class="text-center">Lecture</TableCell>
                                    <TableCell class="text-center">08:00</TableCell>
                                    <TableCell class="text-center">10:00</TableCell>
                                    <TableCell class="text-center"><Badge variant="outline" class="text-emerald-600 border-emerald-600/30 bg-emerald-50">Present</Badge></TableCell>
                                    <TableCell class="text-muted-foreground">-</TableCell>
                                </TableRow>
                                <TableRow class="hover:bg-muted/30">
                                    <TableCell class="text-center">2</TableCell>
                                    <TableCell class="text-center">19 Mar 2024</TableCell>
                                    <TableCell class="text-center">Tutorial</TableCell>
                                    <TableCell class="text-center">08:00</TableCell>
                                    <TableCell class="text-center">10:00</TableCell>
                                    <TableCell class="text-center"><Badge variant="outline" class="text-emerald-600 border-emerald-600/30 bg-emerald-50">Present</Badge></TableCell>
                                    <TableCell class="text-muted-foreground">-</TableCell>
                                </TableRow>
                                <TableRow class="hover:bg-muted/30">
                                    <TableCell class="text-center">3</TableCell>
                                    <TableCell class="text-center">26 Mar 2024</TableCell>
                                    <TableCell class="text-center">Lecture</TableCell>
                                    <TableCell class="text-center">08:00</TableCell>
                                    <TableCell class="text-center">10:00</TableCell>
                                    <TableCell class="text-center"><Badge variant="destructive" class="bg-destructive/10 text-destructive border-transparent">Absent</Badge></TableCell>
                                    <TableCell class="text-destructive font-medium text-xs uppercase tracking-wide">MC Submitted</TableCell>
                                </TableRow>
                                <TableRow class="hover:bg-muted/30">
                                    <TableCell class="text-center">4</TableCell>
                                    <TableCell class="text-center">02 Apr 2024</TableCell>
                                    <TableCell class="text-center">Lecture</TableCell>
                                    <TableCell class="text-center">08:00</TableCell>
                                    <TableCell class="text-center">10:00</TableCell>
                                    <TableCell class="text-center"><Badge variant="outline" class="text-emerald-600 border-emerald-600/30 bg-emerald-50">Present</Badge></TableCell>
                                    <TableCell class="text-muted-foreground">-</TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>
                    </div>
            </AppDataCard>

            <!-- Warning Letter Details Below -->
            <AppDataCard v-if="selectedCourse && selectedSection === 'warning'" icon="check-circle" class="mt-8 shadow-sm border-destructive/20 animate-in fade-in slide-in-from-bottom-4 duration-500">
                <template #title>
                    <span class="text-destructive">Warning Letters for {{ selectedCourse.code }}</span>
                </template>
                <template #actions>
                    <div class="text-right">
                        <h4 class="font-bold text-lg">{{ selectedCourse.name }}</h4>
                        <p class="text-sm text-muted-foreground mt-1">Section: {{ selectedCourse.section }} &bull; Credits: {{ selectedCourse.credits }}</p>
                    </div>
                </template>
                <div class="rounded-xl border bg-background overflow-hidden shadow-sm">
                        <Table class="text-sm">
                            <TableHeader>
                                <TableRow class="bg-muted/50">
                                    <TableHead class="w-[80px] text-center font-bold">NO.</TableHead>
                                    <TableHead class="w-[180px] text-center font-bold">DATE ISSUED</TableHead>
                                    <TableHead class="font-bold w-[200px] text-center">WARNING ID</TableHead>
                                    <TableHead class="font-bold">REFERENCE / REASON</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow v-if="selectedCourse.warningLetter === '-'">
                                    <TableCell colspan="4" class="text-center py-8 text-muted-foreground italic bg-muted/5">No warning letters issued</TableCell>
                                </TableRow>
                                <TableRow v-else>
                                    <TableCell class="text-center">1</TableCell>
                                    <TableCell class="text-center">26 Mar 2024</TableCell>
                                    <TableCell class="text-center font-medium">WL-2024-001</TableCell>
                                    <TableCell>Attendance dropped below 80% limit</TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>
                    </div>
            </AppDataCard>
        </div>
    </StudentLayout>
</template>
