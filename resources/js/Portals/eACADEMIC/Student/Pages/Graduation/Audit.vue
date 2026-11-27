<script setup lang="ts">
import { CheckCircle2, CircleDashed } from '@lucide/vue';
import StudentLayout from '../../Layouts/StudentLayout.vue';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/Shared/Components/ui/card';
import { Badge } from '@/Shared/Components/ui/badge';
import { Progress } from '@/Shared/Components/ui/progress';
import { ScrollArea } from '@/Shared/Components/ui/scroll-area';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/Shared/Components/ui/table';

const requirements = [
    { title: 'University Compulsory Subjects', required: 14, completed: 14, status: 'Completed' },
    { title: 'Core Faculty Subjects', required: 42, completed: 30, status: 'In Progress' },
    { title: 'Elective Subjects', required: 12, completed: 6, status: 'In Progress' },
    { title: 'Industrial Training', required: 12, completed: 0, status: 'Pending' },
];

const totalRequired = requirements.reduce((acc, curr) => acc + curr.required, 0);
const totalCompleted = requirements.reduce((acc, curr) => acc + curr.completed, 0);
const progressPercent = Math.round((totalCompleted / totalRequired) * 100);

const courseLists = [
    { no: 1, code: 'BEE10103', name: 'CALCULUS', expectedSem: '1', sessionTaken: '-', status: 'EXEMPTION', grade: '' },
    { no: 2, code: 'BEE12202', name: 'OCCUPATIONAL SAFETY AND HEALTY', expectedSem: '1', sessionTaken: '-', status: 'EXEMPTION', grade: '' },
    { no: 3, code: 'BEJ10102', name: 'COMPUTER PROGRAMMING', expectedSem: '1', sessionTaken: '20232024/1', status: 'PASS', grade: 'A-' },
    { no: 4, code: 'BEJ10303', name: 'ELECTRIC CIRCUITS I', expectedSem: '1', sessionTaken: '-', status: 'EXEMPTION', grade: '' },
    { no: 5, code: 'BEJ10702', name: 'INSTRUMENTATION AND MEASUREMENT', expectedSem: '1', sessionTaken: '20232024/1', status: 'PASS', grade: 'C-' },
    { no: 6, code: 'BEJ10801', name: 'FUNDAMENTAL ELECTRONICS LABORATORY', expectedSem: '1', sessionTaken: '20222023/2', status: 'PASS', grade: 'A' },
    { no: 7, code: 'UQI10102', name: 'ISLAMIC STUDIES', expectedSem: '1', sessionTaken: '-', status: 'EXEMPTION', grade: '' },
    { no: 8, code: 'UQI10202', name: 'MORAL STUDIES', expectedSem: '1', sessionTaken: '-', status: 'NO DATA', grade: '' },
    { no: 9, code: 'UQU10103', name: 'NATIONHOOD AND CURRENT DEVELOPMENT OF MALAYSIA', expectedSem: '1', sessionTaken: '-', status: 'EXEMPTION', grade: '' },
    { no: 10, code: 'BEE11203', name: 'ORDINARY DIFFERENTIAL EQUATIONS', expectedSem: '2', sessionTaken: '20222023/2', status: 'PASS', grade: 'C' },
    { no: 11, code: 'BEJ10201', name: 'NUMERICAL PROGRAMMING', expectedSem: '2', sessionTaken: '20222023/2', status: 'PASS', grade: 'B' },
    { no: 12, code: 'BEJ10403', name: 'ELECTRIC CIRCUITS II', expectedSem: '2', sessionTaken: '20222023/2', status: 'PASS', grade: 'B-' },
    { no: 13, code: 'BEJ10503', name: 'ANALOG ELECTRONICS', expectedSem: '2', sessionTaken: '-', status: 'EXEMPTION', grade: '' },
    { no: 14, code: 'BEJ10603', name: 'DIGITAL ELECTRONICS', expectedSem: '2', sessionTaken: '-', status: 'EXEMPTION', grade: '' },
    { no: 15, code: 'UHB10102', name: 'ENGLISH FOR HIGHER EDUCATION', expectedSem: '2', sessionTaken: '-', status: 'EXEMPTION', grade: '' },
    { no: 16, code: 'UQI11202', name: 'PHILOSOPHY AND CURRENT ISSUES', expectedSem: '2', sessionTaken: '-', status: 'EXEMPTION', grade: '' },
    { no: 17, code: 'UQU10702', name: 'APPRECIATION, ETHICS AND CIVILIZATION', expectedSem: '2', sessionTaken: '20222023/2', status: 'PASS', grade: 'A' },
    { no: 18, code: 'BEE20303', name: 'MULTIVARIABLE CALCULUS', expectedSem: '3', sessionTaken: '20242025/1', status: 'PASS', grade: 'B-' },
    { no: 19, code: 'BEE22402', name: 'CREATIVITY AND INNOVATION', expectedSem: '3', sessionTaken: '20222023/2', status: 'PASS', grade: 'A' },
    { no: 20, code: 'BEJ20102', name: 'MULTIMEDIA TECHNOLOGY AND APPLICATIONS', expectedSem: '3', sessionTaken: '-', status: 'EXEMPTION', grade: '' },
    { no: 21, code: 'BEJ20203', name: 'SIGNALS AND SYSTEMS', expectedSem: '3', sessionTaken: '20232024/1', status: 'PASS', grade: 'C-' },
    { no: 22, code: 'BEJ20503', name: 'CONTROL SYSTEMS', expectedSem: '3', sessionTaken: '20232024/1', status: 'PASS', grade: 'C+' },
    { no: 23, code: 'BEJ20701', name: 'ELECTRONIC ENGINEERING LABORATORY I', expectedSem: '3', sessionTaken: '-', status: 'EXEMPTION', grade: '' },
    { no: 24, code: 'BEE22503', name: 'ENGINEERING ECONOMIC AND ENTREPRENEURSHIP', expectedSem: '4', sessionTaken: '-', status: 'EXEMPTION', grade: '' },
    { no: 25, code: 'BEE32402', name: 'NUMERICAL METHODS', expectedSem: '4', sessionTaken: '20232024/2', status: 'PASS', grade: 'B+' },
    { no: 26, code: 'BEJ20303', name: 'ELECTROMAGNETIC FIELDS AND WAVES', expectedSem: '4', sessionTaken: '20242025/2', status: 'PASS', grade: 'B' },
    { no: 27, code: 'BEJ20403', name: 'ELECTRICAL MACHINES', expectedSem: '4', sessionTaken: '-', status: 'EXEMPTION', grade: '' },
    { no: 28, code: 'BEJ20603', name: 'POWER SYSTEMS', expectedSem: '4', sessionTaken: '20232024/1', status: 'PASS', grade: 'B' },
    { no: 29, code: 'BEJ20801', name: 'ELECTRONIC ENGINEERING LABORATORY II', expectedSem: '4', sessionTaken: '20222023/2', status: 'PASS', grade: 'A' },
    { no: 30, code: 'UHB20102', name: 'ESSENTIAL ACADEMIC ENGLISH', expectedSem: '4', sessionTaken: '20232024/2', status: 'PASS', grade: 'A-' },
    { no: 31, code: 'BEE30103', name: 'ENGINEERING MANAGEMENT', expectedSem: '5', sessionTaken: '20232024/1', status: 'PASS', grade: 'B' },
    { no: 32, code: 'BEE32302', name: 'ENGINEERS AND SOCIETY', expectedSem: '5', sessionTaken: '20232024/2', status: 'PASS', grade: 'A' },
    { no: 33, code: 'BEE32502', name: 'ENGINEERING STATISTIC', expectedSem: '5', sessionTaken: '-', status: 'EXEMPTION', grade: '' },
    { no: 34, code: 'BEJ30103', name: 'ELECTRONIC COMMUNICATION SYSTEMS', expectedSem: '5', sessionTaken: '-', status: 'EXEMPTION', grade: '' },
    { no: 35, code: 'BEJ30403', name: 'ELECTRONIC CIRCUITS ANALYSIS AND DESIGN', expectedSem: '5', sessionTaken: '20232024/2', status: 'PASS', grade: 'B' },
    { no: 36, code: 'BEJ30503', name: 'DIGITAL DESIGN', expectedSem: '5', sessionTaken: '20232024/2', status: 'PASS', grade: 'B-' },
    { no: 37, code: 'BEJ30701', name: 'ENGINEERING PRACTICES', expectedSem: '5', sessionTaken: '20222023/2', status: 'PASS', grade: 'A+' },
    { no: 38, code: 'BEJ30203', name: 'MICROPROCESSOR AND MICROCONTROLLER', expectedSem: '6', sessionTaken: '20252026/1', status: 'PASS', grade: 'B' },
    { no: 39, code: 'BEJ30303', name: 'COMPUTER ARCHITECTURE AND ORGANIZATION', expectedSem: '6', sessionTaken: '20232024/2', status: 'PASS', grade: 'A-' },
    { no: 40, code: 'BEJ30603', name: 'DIGITAL SIGNAL PROCESSING', expectedSem: '6', sessionTaken: '20242025/1', status: 'PASS', grade: 'B-' },
    { no: 41, code: 'BEJ30801', name: 'ELECTRONIC ENGINEERING LABORATORY III', expectedSem: '6', sessionTaken: '20232024/1', status: 'PASS', grade: 'B+' },
    { no: 42, code: 'BEJ32103', name: 'DATA STRUCTURES AND ALGORITHMS', expectedSem: '6', sessionTaken: '20242025/2', status: 'PASS', grade: 'A-' },
    { no: 43, code: 'BEJ32202', name: 'OPERATING SYSTEMS', expectedSem: '6', sessionTaken: '20242025/2', status: 'PASS', grade: 'A-' },
    { no: 44, code: 'UHB30102', name: 'ENGLISH FOR TECHNICAL PURPOSES', expectedSem: '6', sessionTaken: '20242025/2', status: 'PASS', grade: 'B+' },
    { no: 45, code: 'BEE40602', name: 'FINAL YEAR PROJECT I', expectedSem: '7', sessionTaken: '20242025/2', status: 'PASS', grade: 'A' },
    { no: 46, code: 'BEE40803', name: 'INTEGRATED DESIGN PROJECT', expectedSem: '7', sessionTaken: '20252026/1', status: 'PASS', grade: 'A' },
    { no: 47, code: 'BEJ40401', name: 'ELECTRONICS ENGINEERING LABORATORY IV', expectedSem: '7', sessionTaken: '20232024/2', status: 'PASS', grade: 'A' },
    { no: 48, code: 'BEJ42103', name: 'COMPUTER NETWORKS', expectedSem: '7', sessionTaken: '20242025/1', status: 'PASS', grade: 'B-' },
    { no: 49, code: 'BEJ42303', name: 'SOFTWARE ENGINEERING', expectedSem: '7', sessionTaken: '20242025/1', status: 'PASS', grade: 'B' },
    { no: 50, code: 'BEJ42403', name: 'COMPUTER SYSTEM ENGINEERING', expectedSem: '7', sessionTaken: '-', status: 'NO DATA', grade: '' },
    { no: 51, code: 'BEJ42503', name: 'ADVANCED MICROCONTROLLER', expectedSem: '7', sessionTaken: '-', status: 'NO DATA', grade: '' },
    { no: 52, code: 'BEJ42603', name: 'VLSI SYSTEM DESIGN', expectedSem: '7', sessionTaken: '-', status: 'NO DATA', grade: '' },
    { no: 53, code: 'MEE10103', name: 'ADVANCED ENGINEERING MATHEMATICS', expectedSem: '7', sessionTaken: '-', status: 'NO DATA', grade: '' },
    { no: 54, code: 'MEE10203', name: 'PROGRAMMABLE ELECTRONICS', expectedSem: '7', sessionTaken: '-', status: 'NO DATA', grade: '' },
    { no: 55, code: 'MEE10303', name: 'ADVANCED DIGITAL SIGNAL PROCESSING', expectedSem: '7', sessionTaken: '-', status: 'NO DATA', grade: '' },
    { no: 56, code: 'MEE10403', name: 'COMPUTATIONAL INTELLIGENCE', expectedSem: '7', sessionTaken: '-', status: 'NO DATA', grade: '' },
    { no: 57, code: 'BEE40704', name: 'FINAL YEAR PROJECT II', expectedSem: '8', sessionTaken: '20252026/1', status: 'PASS', grade: 'A' },
    { no: 58, code: 'BEE41103', name: 'HCIA ROUTING AND SWITCHING', expectedSem: '8', sessionTaken: '-', status: 'NO DATA', grade: '' },
    { no: 59, code: 'BEE41203', name: 'HCIA CLOUD COMPUTING', expectedSem: '8', sessionTaken: '-', status: 'NO DATA', grade: '' },
    { no: 60, code: 'BEE41303', name: 'HCIA ARTIFICIAL INTELLIGENCE', expectedSem: '8', sessionTaken: '20242025/2', status: 'PASS', grade: 'A' },
    { no: 61, code: 'BEE41403', name: 'ELECTRIC VEHICLES', expectedSem: '8', sessionTaken: '-', status: 'NO DATA', grade: '' },
    { no: 62, code: 'BEE41503', name: 'PHOTOVOLTAIC SYSTEMS', expectedSem: '8', sessionTaken: '-', status: 'NO DATA', grade: '' },
    { no: 63, code: 'BEE41603', name: 'ROBOT OPERATING SYSTEMS (ROS)', expectedSem: '8', sessionTaken: '-', status: 'NO DATA', grade: '' },
    { no: 64, code: 'BEJ42001', name: 'COMPUTER ENGINEERING LABORATORY', expectedSem: '8', sessionTaken: '20242025/2', status: 'PASS', grade: 'A' },
    { no: 65, code: 'BEJ42203', name: 'EMBEDDED SYSTEMS DESIGN', expectedSem: '8', sessionTaken: '20252026/1', status: 'PASS', grade: 'A-' },
    { no: 66, code: 'BEJ42703', name: 'COMPUTER SECURITY', expectedSem: '8', sessionTaken: '-', status: 'NO DATA', grade: '' },
    { no: 67, code: 'BEJ42803', name: 'ARTIFICIAL INTELLIGENCE', expectedSem: '8', sessionTaken: '20242025/1', status: 'PASS', grade: 'A' },
    { no: 68, code: 'BEJ42903', name: 'IMAGE PROCESSING', expectedSem: '8', sessionTaken: '-', status: 'NO DATA', grade: '' },
    { no: 69, code: 'BEJ43903', name: 'ANALOG IC DESIGN', expectedSem: '8', sessionTaken: '-', status: 'NO DATA', grade: '' },
    { no: 70, code: 'EEF40103', name: 'INTRODUCTION TO BIG DATA', expectedSem: '8', sessionTaken: '20252026/1', status: 'PASS', grade: 'A' },
    { no: 71, code: 'EEF40203', name: 'ENERGY LITERACY', expectedSem: '8', sessionTaken: '-', status: 'NO DATA', grade: '' },
    { no: 72, code: 'EIF40103', name: 'MACHINE LEARNING', expectedSem: '8', sessionTaken: '-', status: 'NO DATA', grade: '' },
    { no: 73, code: 'EWF40103', name: 'DATA SCIENCE AND APPLICATIONS', expectedSem: '8', sessionTaken: '-', status: 'NO DATA', grade: '' },
    { no: 74, code: 'EWF40203', name: 'DATA VISUALISATION', expectedSem: '8', sessionTaken: '-', status: 'NO DATA', grade: '' },
    { no: 75, code: 'UHB40102', name: 'ENGLISH FOR OCCUPATIONAL PURPOSES', expectedSem: '8', sessionTaken: '-', status: 'EXEMPTION', grade: '' },
    { no: 76, code: 'UQU40103', name: 'PROFESSIONALS AT WORK', expectedSem: '8', sessionTaken: '-', status: 'NO DATA', grade: '' },
    { no: 77, code: 'UQU40203', name: 'INTEGRITY AND ANTI- CORRUPTION', expectedSem: '8', sessionTaken: '-', status: 'NO DATA', grade: '' },
    { no: 78, code: 'BEE32205', name: 'INDUSTRIAL TRAINING', expectedSem: '9', sessionTaken: '20232024/3', status: 'PASS', grade: 'HL' },
    { no: 79, code: 'UHB12902', name: 'ENGLISH DEVELOPMENT AND ENGAGEMENT', expectedSem: '9', sessionTaken: '20222023/2', status: 'PASS', grade: 'A' },
    { no: 80, code: 'UHB10902', name: 'MANDARIN COMMUNICATION', expectedSem: '1', sessionTaken: '-', status: 'EXEMPTION', grade: '' },
    { no: 81, code: 'UQR10901', name: 'RELASIS I', expectedSem: '-', sessionTaken: '-', status: '', grade: '' },
    { no: 82, code: 'UQR11001', name: 'RELASIS II', expectedSem: '-', sessionTaken: '-', status: '', grade: '' }
];

const creditRequirement = {
    A: 101, // Obtained Credits
    B: 0,   // Current Credits
    C: 41,  // Credits Transferred
    D: 0,   // Credits Redemption
    E: 2,   // Total Co-Curricular Credits Taken
    F: 2,   // Total Co-Curricular Credits Calculated
};

const expectedAccumulated = (creditRequirement.A + creditRequirement.B + creditRequirement.C) - creditRequirement.D; // 142
const expectedGraduation = (creditRequirement.A + creditRequirement.B + creditRequirement.C + creditRequirement.F) - (creditRequirement.D + creditRequirement.E); // 142
const passCredits = 139;

</script>

<template>
    <StudentLayout title="Graduation Audit"eyebrow="Graduation">
        <div class="flex flex-col gap-6 mx-auto mt-6 mb-12">
            

                        <!-- Student Info Section -->
            <Card class="mb-6 shadow-sm">
                <CardContent class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-x-8 gap-y-4 text-sm">
                        <!-- Left Column -->
                        <div class="md:col-span-8 space-y-3">
                            <div class="grid grid-cols-12 gap-4">
                                <div class="col-span-4 font-semibold text-muted-foreground">Name</div>
                                <div class="col-span-8 uppercase font-medium">DEMO STUDENT</div>
                            </div>
                            <div class="grid grid-cols-12 gap-4">
                                <div class="col-span-4 font-semibold text-muted-foreground">Matric No</div>
                                <div class="col-span-8 font-medium">DEMO-001</div>
                            </div>
                            <div class="grid grid-cols-12 gap-4">
                                <div class="col-span-4 font-semibold text-muted-foreground">IC/Passport No</div>
                                <div class="col-span-8 font-medium">DEMO-ID-001</div>
                            </div>
                            <div class="grid grid-cols-12 gap-4">
                                <div class="col-span-4 font-semibold text-muted-foreground">Programme</div>
                                <div class="col-span-8 uppercase font-medium">BEJ - BACHELOR OF ELECTRONIC ENGINEERING WITH HONOURS</div>
                            </div>
                            <div class="grid grid-cols-12 gap-4">
                                <div class="col-span-4 font-semibold text-muted-foreground">Faculty</div>
                                <div class="col-span-8 uppercase font-medium">E - FACULTY OF ELECTRICAL AND ELECTRONIC ENGINEERING</div>
                            </div>
                            <div class="grid grid-cols-12 gap-4">
                                <div class="col-span-4 font-semibold text-muted-foreground">Curriculum</div>
                                <div class="col-span-8 uppercase font-medium text-xs leading-relaxed">BEJ1516-EC-6 - KEMASUKAN MULAI SESI 2020/2021 - ELEKTIF KOMPUTER (PERUBAHAN KREDIT 137 KEPADA 139)</div>
                            </div>
                            <div class="grid grid-cols-12 gap-4">
                                <div class="col-span-4 font-semibold text-muted-foreground">Approval</div>
                                <div class="col-span-8 font-medium">KPT</div>
                            </div>
                            <div class="grid grid-cols-12 gap-4">
                                <div class="col-span-4 font-semibold text-muted-foreground">Reference No</div>
                                <div class="col-span-8 font-medium">JPT(A)1000/011/001/01 JLD. 8 (33)</div>
                            </div>
                            <div class="grid grid-cols-12 gap-4">
                                <div class="col-span-4 font-semibold text-muted-foreground">Academic Advisor</div>
                                <div class="col-span-8 font-medium">Dr. ROHAIDA BINTI MAT AKIR</div>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="md:col-span-4 space-y-3">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="font-semibold text-muted-foreground">Registration Status</div>
                                <div class="uppercase font-medium">GRADUATE</div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="font-semibold text-muted-foreground">Used Sem</div>
                                <div class="font-medium">6</div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="font-semibold text-muted-foreground">Maximum Sem</div>
                                <div class="font-medium">10</div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="font-semibold text-muted-foreground">Session Enroll</div>
                                <div class="font-medium">20222023 / 2</div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="font-semibold text-muted-foreground">Year of Study</div>
                                <div class="font-medium">4</div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="font-semibold text-muted-foreground">Current GPA</div>
                                <div class="font-medium">3.79</div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="font-semibold text-muted-foreground">Current CPA</div>
                                <div class="font-medium">3.35</div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="font-semibold text-muted-foreground">Pass Credits</div>
                                <div class="font-medium">139</div>
                            </div>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- COURSE LISTS TABLE -->
            <Card>
                <CardHeader>
                    <CardTitle>Course Lists</CardTitle>
                    <CardDescription>All courses in the programme and your status.</CardDescription>
                </CardHeader>
                <CardContent>
                    <ScrollArea class="rounded-md border">
                        <Table>
                            <TableHeader>
                                <TableRow class="bg-muted/50">
                                    <TableHead class="w-[60px] text-center">NO</TableHead>
                                    <TableHead>COURSE CODE</TableHead>
                                    <TableHead>COURSE NAME</TableHead>
                                    <TableHead>EXPECTED SEM TAKEN</TableHead>
                                    <TableHead>SESSION TAKEN</TableHead>
                                    <TableHead>STATUS</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                <TableRow v-for="course in courseLists":key="course.no">
                                    <TableCell class="text-center font-medium">{{ course.no }}</TableCell>
                                    <TableCell class="font-medium">{{ course.code }}</TableCell>
                                    <TableCell>{{ course.name }}</TableCell>
                                    <TableCell>{{ course.expectedSem }}</TableCell>
                                    <TableCell>{{ course.sessionTaken }}</TableCell>
                                    <TableCell>
                                        <div class="flex items-center gap-2">
                                            <Badge v-if="course.grade" variant="outline">{{ course.grade }}</Badge>
                                            <Badge :variant="course.status === 'PASS' || course.status === 'EXEMPTION' ? 'default' : 'outline'"
                                                :class="course.status === 'PASS' || course.status === 'EXEMPTION' ? 'bg-green-500 hover:bg-green-600' : 'bg-muted text-muted-foreground'">
                                                {{ course.status }}
                                            </Badge>
                                        </div>
                                    </TableCell>
                                </TableRow>
                            </TableBody>
                        </Table>
                    </ScrollArea>
                </CardContent>
            </Card>

            <!-- CREDITS REQUIREMENT TABLE -->
            <Card>
                <CardHeader>
                    <CardTitle class="uppercase tracking-wider text-base border-b pb-3 mb-2">Credits Requirement</CardTitle>
                </CardHeader>
                <CardContent>
                    <Table class="rounded-md border">
                        <TableBody>
                            <TableRow>
                                <TableCell class="font-medium text-muted-foreground">[A] OBTAINED CREDITS</TableCell>
                                <TableCell class="text-center font-semibold">{{ creditRequirement.A }}</TableCell>
                                <TableCell class="font-medium text-muted-foreground">[B] CURRENT CREDITS</TableCell>
                                <TableCell class="text-center font-semibold">{{ creditRequirement.B }}</TableCell>
                            </TableRow>
                            <TableRow>
                                <TableCell class="font-medium text-muted-foreground">[C] CREDITS TRANSFERRED</TableCell>
                                <TableCell class="text-center font-semibold">{{ creditRequirement.C }}</TableCell>
                                <TableCell class="font-medium text-muted-foreground">[D] CREDITS REDEMPTION</TableCell>
                                <TableCell class="text-center font-semibold">{{ creditRequirement.D }}</TableCell>
                            </TableRow>
                            <TableRow>
                                <TableCell class="font-medium text-muted-foreground">[E] TOTAL CO-CURRICULAR CREDITS TAKEN</TableCell>
                                <TableCell class="text-center font-semibold">{{ creditRequirement.E }}</TableCell>
                                <TableCell class="font-medium text-muted-foreground">[F] TOTAL CO-CURRICULAR CREDITS CALCULATED</TableCell>
                                <TableCell class="text-center font-semibold">{{ creditRequirement.F }}</TableCell>
                            </TableRow>
                            <TableRow>
                                <TableCell colspan="3">
                                    <div class="font-bold">[G] EXPECTED TOTAL CREDITS ACCUMULATED</div>
                                    <div class="text-xs text-muted-foreground">G = (A+B+C)-(D)</div>
                                </TableCell>
                                <TableCell class="text-center font-bold">{{ expectedAccumulated }}</TableCell>
                            </TableRow>
                            <TableRow class="bg-muted/20">
                                <TableCell colspan="3">
                                    <div class="font-bold">[H] EXPECTED TOTAL CREDITS FOR GRADUATION</div>
                                    <div class="text-xs text-muted-foreground">H = (A+B+C+F)-(D+E)</div>
                                </TableCell>
                                <TableCell class="text-center font-bold">{{ expectedGraduation }}</TableCell>
                            </TableRow>
                            <TableRow>
                                <TableCell colspan="3"class="font-bold">PASS CREDITS</TableCell>
                                <TableCell class="text-center font-bold">{{ passCredits }}</TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>

        </div>
    </StudentLayout>
</template>
