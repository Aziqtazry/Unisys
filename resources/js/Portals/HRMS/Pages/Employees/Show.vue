<script setup lang="ts">
import HRMSLayout from '../../Layouts/HRMSLayout.vue';
import {
    User, Briefcase, Clock3, CalendarCheck, Plane, GraduationCap,
    HeartPulse, Banknote, FileText, TrendingUp, ArrowLeft, Mail,
    Phone, MapPin, Building2, Shield, KeyRound, Plus, Pencil, Trash2,
    CheckCircle2, XCircle, Calendar, Download, Eye, Minus,
} from '@lucide/vue';
import { ref, computed, type Component } from 'vue';
import { Avatar, AvatarFallback } from '@/Shared/Components/ui/avatar';
import { Badge } from '@/Shared/Components/ui/badge';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';
import { Label } from '@/Shared/Components/ui/label';
import { Textarea } from '@/Shared/Components/ui/textarea';
import { Switch } from '@/Shared/Components/ui/switch';
import { Separator } from '@/Shared/Components/ui/separator';
import {
    Table, TableBody, TableCell, TableHead, TableHeader, TableRow,
} from '@/Shared/Components/ui/table';
import {
    Tabs, TabsList, TabsTrigger,
} from '@/Shared/Components/ui/tabs';
import StatusPill from '../../Components/StatusPill.vue';

type Tab = {
    key: string;
    label: string;
    icon: Component;
};

const tabs: Tab[] = [
    { key: 'overview', label: 'Overview', icon: User },
    { key: 'position', label: 'Position', icon: Briefcase },
    { key: 'attendance', label: 'Attendance', icon: Clock3 },
    { key: 'leave', label: 'Leave', icon: CalendarCheck },
    { key: 'passport', label: 'Passport', icon: Plane },
    { key: 'training', label: 'Training', icon: GraduationCap },
    { key: 'benefit', label: 'Medical Claim', icon: HeartPulse },
    { key: 'overtime', label: 'Overtime', icon: Banknote },
    { key: 'pay-slip', label: 'Pay Slip', icon: FileText },
    { key: 'kpi', label: 'KPI', icon: TrendingUp },
];

const activeTab = ref('overview');

const employee = ref({
    staffNo: 'AC-0188',
    name: 'Dr. Amir Zain',
    email: 'amir.zain@unisys.edu.my',
    phone: '+60 12-345 6789',
    altPhone: '+60 16-111 2222',
    icPassport: '850514-14-5678',
    birthday: '1985-05-14',
    gender: 'Male',
    maritalStatus: 'Married',
    race: 'Malay',
    religion: 'Islam',
    nationality: 'Malaysian',
    address1: '23, Jalan Bunga Raya',
    address2: 'Bandar Baru Bangi',
    postcode: '53100',
    city: 'Bangi',
    state: 'Selangor',
    country: 'Malaysia',
    emergencyName: 'Siti Aminah',
    emergencyRelationship: 'Spouse',
    emergencyPhone: '+60 13-999 8877',
    department: 'Faculty of Computing',
    position: 'Senior Lecturer',
    jobGrade: 'N44',
    category: 'Permanent',
    status: 'Active',
    dateJoin: '2015-02-01',
    supervisor: 'Prof. Dr. Rahim Sani',
    campus: 'APEX Kuala Lumpur',
    epfNumber: 'EPF-0099887766',
    socsoNumber: 'SC-20150201-009',
    incomeTaxNumber: 'SG-99887766',
    canLecture: true,
    accountStatus: 'Active' as const,
    initials: 'AZ',
});

// --- Position tab data ---
const positions = ref([
    {
        id: 1,
        type: 'Main Position',
        status: 'Active',
        active: true,
        jobGrade: 'N44 - Senior Lecturer',
        category: 'Academic',
        faculty: 'Faculty of Computing',
        department: 'Department of Software Engineering',
        dateJoin: '2015-02-01',
        dateLeft: null as string | null,
        reportTo: 'AC-0001 — Prof. Dr. Rahim Sani',
        canLecture: true,
        teachingPermit: 'TP-2024-0188',
        apc: 'APC-2024-0188',
        qualified: true,
    },
    {
        id: 2,
        type: 'Appointed Position',
        status: 'Active',
        active: true,
        jobGrade: 'N41 - Lecturer',
        category: 'Academic',
        faculty: 'Faculty of Computing',
        department: 'Department of AI',
        dateJoin: '2010-09-15',
        dateLeft: '2015-01-31',
        reportTo: 'AC-0001 — Prof. Dr. Rahim Sani',
        canLecture: true,
        teachingPermit: null,
        apc: null,
        qualified: true,
    },
]);

// --- Attendance summary ---
const attendanceData = ref([
    { month: 'January', present: 20, absent: 1, late: 2, leave: 2, rate: '90%' },
    { month: 'February', present: 19, absent: 0, late: 1, leave: 3, rate: '95%' },
    { month: 'March', present: 21, absent: 0, late: 0, leave: 1, rate: '100%' },
    { month: 'April', present: 20, absent: 2, late: 1, leave: 0, rate: '87%' },
    { month: 'May', present: 22, absent: 0, late: 0, leave: 0, rate: '100%' },
    { month: 'June', present: 18, absent: 1, late: 2, leave: 3, rate: '82%' },
]);

// --- Leave entitlements ---
const leaveData = ref([
    { type: 'Annual Leave', entitlement: 14, used: 6, balance: 8, carryForward: 2 },
    { type: 'Medical Leave', entitlement: 14, used: 3, balance: 11, carryForward: 0 },
    { type: 'Maternity Leave', entitlement: 60, used: 0, balance: 60, carryForward: 0 },
    { type: 'Emergency Leave', entitlement: 3, used: 1, balance: 2, carryForward: 0 },
    { type: 'Hospitalisation', entitlement: 30, used: 0, balance: 30, carryForward: 0 },
]);

// --- Passport tab ---
const passportData = ref({
    passportNo: 'A12345678',
    issueDate: '2022-03-10',
    expiryDate: '2027-03-09',
    issueCountry: 'Malaysia',
    visa: [
        { id: 1, visaType: 'Employment Pass', visaNo: 'EP-2024-0188', issueDate: '2024-01-15', expiryDate: '2027-01-14', country: 'Malaysia' },
        { id: 2, visaType: 'Professional Visit', visaNo: 'PV-2023-5544', issueDate: '2023-06-01', expiryDate: '2024-05-31', country: 'Singapore' },
    ],
    permit: [
        { id: 1, permitType: 'Teaching Permit', permitNo: 'TP-2024-0188', issueDate: '2024-02-01', expiryDate: '2027-01-31', issuingBody: 'MQA' },
    ],
});

// --- Training tab ---
const trainingData = ref([
    { id: 1, year: 2024, title: 'Advanced AI in Education', amount: 3500, balance: 6500, remarks: 'Fully sponsored' },
    { id: 2, year: 2024, title: 'Research Methodology Workshop', amount: 1500, balance: 5000, remarks: 'Internal training' },
    { id: 3, year: 2023, title: 'Cloud Computing Certification', amount: 4200, balance: 800, remarks: 'AWS Certification' },
]);

// --- Benefit (Medical Claim) tab ---
const benefitData = ref({
    annualLimit: 5000,
    used: 1850,
    balance: 3150,
    claims: [
        { id: 1, date: '2024-06-15', benefitType: 'Outpatient', hospital: 'KPJ Specialist', patient: 'Self', amount: 450, status: 'Approved' as const },
        { id: 2, date: '2024-05-20', benefitType: 'Specialist', hospital: 'Sunway Medical', patient: 'Spouse', amount: 900, status: 'Approved' as const },
        { id: 3, date: '2024-07-01', benefitType: 'Dental', hospital: 'Klinik Pergigian Mawar', patient: 'Self', amount: 500, status: 'Pending' as const },
        { id: 4, date: '2024-03-10', benefitType: 'Inpatient', hospital: 'Pantai Hospital', patient: 'Self', amount: 0, status: 'Rejected' as const },
    ],
});

// --- Overtime tab ---
const overtimeData = ref({
    enabled: true,
    totalHours: 48,
    monthHours: 12,
    entries: [
        { id: 1, date: '2024-07-05', task: 'Exam grading supervision', start: '17:00', end: '21:00', hours: 4, minusOne: false, status: 'Approved' as const },
        { id: 2, date: '2024-07-08', task: 'Open day preparation', start: '18:00', end: '22:00', hours: 4, minusOne: false, status: 'Approved' as const },
        { id: 3, date: '2024-07-12', task: 'Student consultation (holiday)', start: '09:00', end: '13:00', hours: 4, minusOne: true, status: 'Pending' as const },
    ],
});

// --- Pay slip tab ---
const payslipData = ref([
    { id: 1, month: 'June', year: 2024, basicSalary: 8500, allowances: 1200, deductions: 2100, netPay: 7600, status: 'Published' as const },
    { id: 2, month: 'May', year: 2024, basicSalary: 8500, allowances: 1200, deductions: 2100, netPay: 7600, status: 'Published' as const },
    { id: 3, month: 'April', year: 2024, basicSalary: 8500, allowances: 1000, deductions: 2050, netPay: 7450, status: 'Published' as const },
    { id: 4, month: 'July', year: 2024, basicSalary: 8500, allowances: 1500, deductions: 2200, netPay: 7800, status: 'Draft' as const },
]);

// --- KPI tab ---
const kpiData = ref([
    { id: 1, year: 2024, kpi: 'Teaching Quality', target: '4.5/5.0', achieved: '4.6/5.0', weight: 30, score: 28, status: 'Exceeded' as const },
    { id: 2, year: 2024, kpi: 'Research Publications', target: '2 papers', achieved: '3 papers', weight: 25, score: 25, status: 'Exceeded' as const },
    { id: 3, year: 2024, kpi: 'Student Supervision', target: '8 students', achieved: '11 students', weight: 20, score: 20, status: 'Exceeded' as const },
    { id: 4, year: 2024, kpi: 'Service & Administration', target: 'Participate in 3 committees', achieved: '2 committees', weight: 15, score: 10, status: 'Below Target' as const },
    { id: 5, year: 2024, kpi: 'Professional Development', target: '2 courses', achieved: '2 courses', weight: 10, score: 10, status: 'Met Target' as const },
]);

// --- Overview tab: family, education, career ---
const familyMembers = ref([
    { id: 1, name: 'Siti Aminah', ic: '881010-50-1234', gender: 'Female', birthday: '1988-10-10', relationship: 'Spouse', occupation: 'Teacher', company: 'SK Bandar Baru Bangi', phone: '+60 13-999 8877', email: 'siti.aminah@email.com' },
    { id: 2, name: 'Ahmad Zikri', ic: '20150614-14-9012', gender: 'Male', birthday: '2015-06-14', relationship: 'Son', occupation: 'Student', company: 'SK Bandar Baru Bangi', phone: '', email: '' },
]);

const educationRecords = ref([
    { id: 1, qualification: 'PhD', university: 'University of Malaya', course: 'Computer Science (AI)', achievement: 'Distinction', yearStart: '2010', yearEnd: '2014' },
    { id: 2, qualification: 'Master', university: 'Universiti Kebangsaan Malaysia', course: 'Software Engineering', achievement: 'CGPA 3.85', yearStart: '2008', yearEnd: '2010' },
    { id: 3, qualification: 'Bachelor', university: 'University of Malaya', course: 'Computer Science', achievement: 'First Class Honours', yearStart: '2004', yearEnd: '2008' },
]);

const careerHistory = ref([
    { id: 1, company: 'APEX College Kuala Lumpur', department: 'Faculty of Computing', position: 'Senior Lecturer', jobGrade: 'N44', startDate: '2015-02-01', endDate: null as string | null },
    { id: 2, company: 'Multimedia University', department: 'Faculty of IT', position: 'Lecturer', jobGrade: 'N41', startDate: '2010-01-05', endDate: '2015-01-31' },
]);

const totalKpiScore = computed(() => kpiData.value.reduce((sum, k) => sum + k.score, 0));
const totalKpiWeight = computed(() => kpiData.value.reduce((sum, k) => sum + k.weight, 0));
</script>

<template>
    <HRMSLayout title="Employee Detail">
        <!-- Back link -->
        <div class="mb-4">
            <a href="/hrms/employees" class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-blue-700 transition-colors">
                <ArrowLeft class="size-4" />
                Back to Employees
            </a>
        </div>

        <!-- Employee header card -->
        <section class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-4">
                    <Avatar class="size-16 rounded-2xl border border-slate-200 bg-blue-50">
                        <AvatarFallback class="rounded-2xl text-xl font-bold text-blue-700">{{ employee.initials }}</AvatarFallback>
                    </Avatar>
                    <div>
                        <div class="flex items-center gap-3">
                            <h1 class="text-xl font-bold text-slate-950">{{ employee.name }}</h1>
                            <StatusPill :tone="employee.accountStatus === 'Active' ? 'green' : 'yellow'">{{ employee.accountStatus }}</StatusPill>
                        </div>
                        <p class="mt-1 text-sm text-slate-500">{{ employee.staffNo }} &middot; {{ employee.position }} &middot; {{ employee.department }}</p>
                        <div class="mt-2 flex flex-wrap gap-1.5">
                            <Badge variant="secondary" class="text-xs">{{ employee.jobGrade }}</Badge>
                            <Badge variant="secondary" class="text-xs">{{ employee.category }}</Badge>
                            <Badge variant="secondary" class="text-xs">{{ employee.campus }}</Badge>
                            <Badge v-if="employee.canLecture" variant="secondary" class="text-xs bg-blue-50 text-blue-700">Can Lecture</Badge>
                        </div>
                    </div>
                </div>
                <div class="flex gap-2">
                    <Button variant="outline" size="sm"><KeyRound class="mr-2 size-4" /> Reset Password</Button>
                    <Button variant="outline" size="sm" class="text-rose-600 border-rose-200 hover:bg-rose-50"><KeyRound class="mr-2 size-4" /> Force Reset</Button>
                </div>
            </div>

            <!-- Quick info row -->
            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="flex items-center gap-3">
                    <div class="flex size-9 items-center justify-center rounded-lg bg-slate-50 text-slate-500"><Mail class="size-4" /></div>
                    <div>
                        <p class="text-xs font-medium text-slate-400">Email</p>
                        <p class="text-sm font-semibold text-slate-700">{{ employee.email }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="flex size-9 items-center justify-center rounded-lg bg-slate-50 text-slate-500"><Phone class="size-4" /></div>
                    <div>
                        <p class="text-xs font-medium text-slate-400">Phone</p>
                        <p class="text-sm font-semibold text-slate-700">{{ employee.phone }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="flex size-9 items-center justify-center rounded-lg bg-slate-50 text-slate-500"><Calendar class="size-4" /></div>
                    <div>
                        <p class="text-xs font-medium text-slate-400">Date Joined</p>
                        <p class="text-sm font-semibold text-slate-700">{{ employee.dateJoin }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="flex size-9 items-center justify-center rounded-lg bg-slate-50 text-slate-500"><Building2 class="size-4" /></div>
                    <div>
                        <p class="text-xs font-medium text-slate-400">Department</p>
                        <p class="text-sm font-semibold text-slate-700">{{ employee.department }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Tabs -->
        <Tabs v-model="activeTab" class="w-full">
            <div class="mb-6 overflow-x-auto">
                <TabsList class="inline-flex h-auto w-max gap-1 rounded-xl border border-slate-200 bg-white p-1.5 shadow-sm">
                    <TabsTrigger
                        v-for="tab in tabs"
                        :key="tab.key"
                        :value="tab.key"
                        class="flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-medium data-[state=active]:bg-blue-50 data-[state=active]:text-blue-700"
                    >
                        <component :is="tab.icon" class="size-4" />
                        {{ tab.label }}
                    </TabsTrigger>
                </TabsList>
            </div>

            <!-- ============ OVERVIEW ============ -->
            <div v-show="activeTab === 'overview'" class="grid gap-6 lg:grid-cols-3">
                <!-- Left: Personal & Contact -->
                <div class="space-y-6">
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <h3 class="font-bold text-slate-950">Personal Info</h3>
                            <button class="text-blue-600 hover:text-blue-700"><Pencil class="size-4" /></button>
                        </div>
                        <dl class="mt-4 space-y-3 text-sm">
                            <div class="flex justify-between"><dt class="text-slate-400">IC / Passport</dt><dd class="font-semibold text-slate-700">{{ employee.icPassport }}</dd></div>
                            <div class="flex justify-between"><dt class="text-slate-400">Birthday</dt><dd class="font-semibold text-slate-700">{{ employee.birthday }}</dd></div>
                            <div class="flex justify-between"><dt class="text-slate-400">Gender</dt><dd class="font-semibold text-slate-700">{{ employee.gender }}</dd></div>
                            <div class="flex justify-between"><dt class="text-slate-400">Marital Status</dt><dd class="font-semibold text-slate-700">{{ employee.maritalStatus }}</dd></div>
                            <div class="flex justify-between"><dt class="text-slate-400">Race</dt><dd class="font-semibold text-slate-700">{{ employee.race }}</dd></div>
                            <div class="flex justify-between"><dt class="text-slate-400">Religion</dt><dd class="font-semibold text-slate-700">{{ employee.religion }}</dd></div>
                            <div class="flex justify-between"><dt class="text-slate-400">Nationality</dt><dd class="font-semibold text-slate-700">{{ employee.nationality }}</dd></div>
                        </dl>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <h3 class="font-bold text-slate-950">Contact</h3>
                            <button class="text-blue-600 hover:text-blue-700"><Pencil class="size-4" /></button>
                        </div>
                        <dl class="mt-4 space-y-3 text-sm">
                            <div class="flex justify-between"><dt class="text-slate-400">Email</dt><dd class="font-semibold text-slate-700">{{ employee.email }}</dd></div>
                            <div class="flex justify-between"><dt class="text-slate-400">Mobile</dt><dd class="font-semibold text-slate-700">{{ employee.phone }}</dd></div>
                            <div class="flex justify-between"><dt class="text-slate-400">Alt. Phone</dt><dd class="font-semibold text-slate-700">{{ employee.altPhone }}</dd></div>
                        </dl>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <h3 class="font-bold text-slate-950">Address</h3>
                            <button class="text-blue-600 hover:text-blue-700"><Pencil class="size-4" /></button>
                        </div>
                        <p class="mt-4 text-sm font-medium text-slate-700">{{ employee.address1 }}</p>
                        <p class="text-sm text-slate-500">{{ employee.address2 }}</p>
                        <Separator class="my-3" />
                        <dl class="space-y-2 text-sm">
                            <div class="flex justify-between"><dt class="text-slate-400">City</dt><dd class="font-semibold text-slate-700">{{ employee.city }}</dd></div>
                            <div class="flex justify-between"><dt class="text-slate-400">State</dt><dd class="font-semibold text-slate-700">{{ employee.state }}</dd></div>
                            <div class="flex justify-between"><dt class="text-slate-400">Postcode</dt><dd class="font-semibold text-slate-700">{{ employee.postcode }}</dd></div>
                            <div class="flex justify-between"><dt class="text-slate-400">Country</dt><dd class="font-semibold text-slate-700">{{ employee.country }}</dd></div>
                        </dl>
                    </div>
                </div>

                <!-- Middle: Emergency & Employment -->
                <div class="space-y-6">
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <h3 class="font-bold text-slate-950">Emergency Contact</h3>
                            <button class="text-blue-600 hover:text-blue-700"><Pencil class="size-4" /></button>
                        </div>
                        <dl class="mt-4 space-y-3 text-sm">
                            <div class="flex justify-between"><dt class="text-slate-400">Name</dt><dd class="font-semibold text-slate-700">{{ employee.emergencyName }}</dd></div>
                            <div class="flex justify-between"><dt class="text-slate-400">Relationship</dt><dd class="font-semibold text-slate-700">{{ employee.emergencyRelationship }}</dd></div>
                            <div class="flex justify-between"><dt class="text-slate-400">Phone</dt><dd class="font-semibold text-slate-700">{{ employee.emergencyPhone }}</dd></div>
                        </dl>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <h3 class="font-bold text-slate-950">Employment Info</h3>
                        <dl class="mt-4 space-y-3 text-sm">
                            <div class="flex justify-between"><dt class="text-slate-400">Position</dt><dd class="font-semibold text-slate-700">{{ employee.position }}</dd></div>
                            <div class="flex justify-between"><dt class="text-slate-400">Job Grade</dt><dd class="font-semibold text-slate-700">{{ employee.jobGrade }}</dd></div>
                            <div class="flex justify-between"><dt class="text-slate-400">Category</dt><dd class="font-semibold text-slate-700">{{ employee.category }}</dd></div>
                            <div class="flex justify-between"><dt class="text-slate-400">Department</dt><dd class="font-semibold text-slate-700">{{ employee.department }}</dd></div>
                            <div class="flex justify-between"><dt class="text-slate-400">Supervisor</dt><dd class="font-semibold text-slate-700">{{ employee.supervisor }}</dd></div>
                            <div class="flex justify-between"><dt class="text-slate-400">Date Joined</dt><dd class="font-semibold text-slate-700">{{ employee.dateJoin }}</dd></div>
                            <div class="flex justify-between"><dt class="text-slate-400">Campus</dt><dd class="font-semibold text-slate-700">{{ employee.campus }}</dd></div>
                            <div class="flex justify-between"><dt class="text-slate-400">EPF No.</dt><dd class="font-semibold text-slate-700">{{ employee.epfNumber }}</dd></div>
                            <div class="flex justify-between"><dt class="text-slate-400">SOCSO No.</dt><dd class="font-semibold text-slate-700">{{ employee.socsoNumber }}</dd></div>
                            <div class="flex justify-between"><dt class="text-slate-400">Income Tax No.</dt><dd class="font-semibold text-slate-700">{{ employee.incomeTaxNumber }}</dd></div>
                        </dl>
                    </div>
                </div>

                <!-- Right: Family, Education, Career -->
                <div class="space-y-6">
                    <!-- Family -->
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <h3 class="font-bold text-slate-950">Family Members</h3>
                            <button class="text-blue-600 hover:text-blue-700"><Plus class="size-4" /></button>
                        </div>
                        <div class="mt-4 space-y-3">
                            <div v-for="fam in familyMembers" :key="fam.id" class="rounded-xl border border-slate-100 bg-slate-50/50 p-3">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-bold text-slate-950">{{ fam.name }}</p>
                                    <div class="flex gap-1">
                                        <button class="text-slate-400 hover:text-blue-600"><Pencil class="size-3.5" /></button>
                                        <button class="text-slate-400 hover:text-rose-600"><Trash2 class="size-3.5" /></button>
                                    </div>
                                </div>
                                <p class="mt-1 text-xs text-slate-500">{{ fam.relationship }} &middot; {{ fam.gender }} &middot; {{ fam.birthday }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ fam.occupation }}{{ fam.company ? ' @ ' + fam.company : '' }}</p>
                                <p v-if="fam.phone" class="mt-0.5 text-xs text-slate-500">{{ fam.phone }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Education -->
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <h3 class="font-bold text-slate-950">Education</h3>
                            <button class="text-blue-600 hover:text-blue-700"><Plus class="size-4" /></button>
                        </div>
                        <div class="mt-4 space-y-3">
                            <div v-for="edu in educationRecords" :key="edu.id" class="rounded-xl border border-slate-100 bg-slate-50/50 p-3">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-bold text-slate-950">{{ edu.qualification }}</p>
                                    <div class="flex gap-1">
                                        <button class="text-slate-400 hover:text-blue-600"><Pencil class="size-3.5" /></button>
                                        <button class="text-slate-400 hover:text-rose-600"><Trash2 class="size-3.5" /></button>
                                    </div>
                                </div>
                                <p class="mt-1 text-xs text-slate-500">{{ edu.university }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ edu.course }}</p>
                                <div class="mt-1 flex items-center gap-2">
                                    <Badge variant="secondary" class="text-[10px]">{{ edu.achievement }}</Badge>
                                    <span class="text-xs text-slate-400">{{ edu.yearStart }} — {{ edu.yearEnd }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Career History -->
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-center justify-between">
                            <h3 class="font-bold text-slate-950">Career History</h3>
                            <button class="text-blue-600 hover:text-blue-700"><Plus class="size-4" /></button>
                        </div>
                        <div class="mt-4 space-y-3">
                            <div v-for="career in careerHistory" :key="career.id" class="rounded-xl border border-slate-100 bg-slate-50/50 p-3">
                                <div class="flex items-center justify-between">
                                    <p class="text-sm font-bold text-slate-950">{{ career.position }}</p>
                                    <div class="flex gap-1">
                                        <button class="text-slate-400 hover:text-blue-600"><Pencil class="size-3.5" /></button>
                                        <button class="text-slate-400 hover:text-rose-600"><Trash2 class="size-3.5" /></button>
                                    </div>
                                </div>
                                <p class="mt-1 text-xs text-slate-500">{{ career.company }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ career.department }}</p>
                                <div class="mt-1 flex items-center gap-2">
                                    <Badge variant="secondary" class="text-[10px]">{{ career.jobGrade }}</Badge>
                                    <span class="text-xs text-slate-400">{{ career.startDate }} — {{ career.endDate ?? 'Present' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ============ POSITION ============ -->
            <div v-show="activeTab === 'position'" class="space-y-6">
                <div v-for="pos in positions" :key="pos.id" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <Badge :variant="pos.type === 'Main Position' ? 'default' : 'secondary'" class="text-xs">{{ pos.type }}</Badge>
                            <StatusPill :tone="pos.active ? 'green' : 'gray'">{{ pos.status }}</StatusPill>
                        </div>
                        <div class="flex gap-1">
                            <Button variant="ghost" size="icon" class="size-8 text-blue-600 hover:bg-blue-50" title="View Detail"><Eye class="size-4" /></Button>
                            <Button variant="ghost" size="icon" class="size-8 hover:bg-blue-50 hover:text-blue-700" title="Edit"><Pencil class="size-4" /></Button>
                            <Button variant="ghost" size="icon" class="size-8 text-rose-600 hover:bg-rose-50" title="Delete"><Trash2 class="size-4" /></Button>
                        </div>
                    </div>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <div>
                            <dt class="text-xs font-medium text-slate-400">Job Grade</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-700">{{ pos.jobGrade }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-slate-400">Category</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-700">{{ pos.category }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-slate-400">Faculty / Division</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-700">{{ pos.faculty }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-slate-400">Department / Unit</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-700">{{ pos.department }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-slate-400">Duration</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-700">{{ pos.dateJoin }} — {{ pos.dateLeft ?? 'Present' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-slate-400">Report To</dt>
                            <dd class="mt-1 text-sm font-semibold text-slate-700">{{ pos.reportTo }}</dd>
                        </div>
                    </div>
                    <Separator class="my-4" />
                    <div class="flex flex-wrap items-center gap-4">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-medium text-slate-400">Can Lecture:</span>
                            <Switch :model-value="pos.canLecture" disabled />
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-medium text-slate-400">Teaching Permit:</span>
                            <Badge v-if="pos.teachingPermit" variant="secondary" class="text-xs">{{ pos.teachingPermit }}</Badge>
                            <Badge v-else variant="outline" class="text-xs text-slate-400">None</Badge>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-medium text-slate-400">APC:</span>
                            <Badge v-if="pos.apc" variant="secondary" class="text-xs">{{ pos.apc }}</Badge>
                            <Badge v-else variant="outline" class="text-xs text-slate-400">None</Badge>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-medium text-slate-400">Qualified:</span>
                            <CheckCircle2 v-if="pos.qualified" class="size-4 text-emerald-500" />
                            <XCircle v-else class="size-4 text-rose-500" />
                        </div>
                    </div>
                </div>
                <Button variant="outline" size="icon" class="mx-auto block border-dashed" title="Add Position"><Plus class="size-4" /></Button>
            </div>

            <!-- ============ ATTENDANCE ============ -->
            <div v-show="activeTab === 'attendance'" class="space-y-6">
                <div class="grid gap-4 sm:grid-cols-4">
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium text-slate-400">Avg Attendance Rate</p>
                        <p class="mt-1 text-2xl font-bold text-slate-950">92%</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium text-slate-400">Total Present (6mo)</p>
                        <p class="mt-1 text-2xl font-bold text-emerald-600">120</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium text-slate-400">Total Absent</p>
                        <p class="mt-1 text-2xl font-bold text-rose-600">4</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium text-slate-400">Total Late</p>
                        <p class="mt-1 text-2xl font-bold text-amber-600">6</p>
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 p-5">
                        <h3 class="font-bold text-slate-950">Monthly Attendance Summary</h3>
                    </div>
                    <Table>
                        <TableHeader>
                            <TableRow class="bg-slate-50">
                                <TableHead class="px-5">Month</TableHead>
                                <TableHead class="px-5">Present</TableHead>
                                <TableHead class="px-5">Absent</TableHead>
                                <TableHead class="px-5">Late</TableHead>
                                <TableHead class="px-5">Leave</TableHead>
                                <TableHead class="px-5">Rate</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="att in attendanceData" :key="att.month" class="hover:bg-slate-50">
                                <TableCell class="px-5 font-semibold text-slate-900">{{ att.month }}</TableCell>
                                <TableCell class="px-5 text-emerald-600 font-medium">{{ att.present }}</TableCell>
                                <TableCell class="px-5 text-rose-600 font-medium">{{ att.absent }}</TableCell>
                                <TableCell class="px-5 text-amber-600 font-medium">{{ att.late }}</TableCell>
                                <TableCell class="px-5 text-blue-600 font-medium">{{ att.leave }}</TableCell>
                                <TableCell class="px-5">
                                    <Badge :variant="parseInt(att.rate) >= 95 ? 'default' : parseInt(att.rate) >= 85 ? 'secondary' : 'destructive'" class="text-xs">{{ att.rate }}</Badge>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </div>
            </div>

            <!-- ============ LEAVE ============ -->
            <div v-show="activeTab === 'leave'" class="space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-slate-200 p-5">
                        <h3 class="font-bold text-slate-950">Leave Entitlements</h3>
                        <Button variant="ghost" size="icon" class="size-8 hover:bg-blue-50 hover:text-blue-700" title="Add Leave"><Plus class="size-4" /></Button>
                    </div>
                    <Table>
                        <TableHeader>
                            <TableRow class="bg-slate-50">
                                <TableHead class="px-5">Leave Type</TableHead>
                                <TableHead class="px-5">Entitlement</TableHead>
                                <TableHead class="px-5">Used</TableHead>
                                <TableHead class="px-5">Balance</TableHead>
                                <TableHead class="px-5">Carry Forward</TableHead>
                                <TableHead class="px-5 text-right">Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="lv in leaveData" :key="lv.type" class="hover:bg-slate-50">
                                <TableCell class="px-5 font-semibold text-slate-900">{{ lv.type }}</TableCell>
                                <TableCell class="px-5">{{ lv.entitlement }} days</TableCell>
                                <TableCell class="px-5 text-rose-600">{{ lv.used }} days</TableCell>
                                <TableCell class="px-5 text-emerald-600 font-medium">{{ lv.balance }} days</TableCell>
                                <TableCell class="px-5 text-slate-500">{{ lv.carryForward }} days</TableCell>
                                <TableCell class="px-5 text-right">
                                    <div class="flex justify-end gap-1">
                                        <Button variant="ghost" size="icon" class="size-7 text-emerald-600 hover:bg-emerald-50" title="Add days"><Plus class="size-3.5" /></Button>
                                        <Button variant="ghost" size="icon" class="size-7 text-rose-600 hover:bg-rose-50" title="Subtract days"><Minus class="size-3.5" /></Button>
                                    </div>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </div>
            </div>

            <!-- ============ PASSPORT ============ -->
            <div v-show="activeTab === 'passport'" class="space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between">
                        <h3 class="font-bold text-slate-950">Passport</h3>
                        <Button variant="ghost" size="icon" class="size-8 hover:bg-blue-50 hover:text-blue-700" title="Edit Passport"><Pencil class="size-4" /></Button>
                    </div>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <div><dt class="text-xs font-medium text-slate-400">Passport No.</dt><dd class="mt-1 text-sm font-semibold text-slate-700">{{ passportData.passportNo }}</dd></div>
                        <div><dt class="text-xs font-medium text-slate-400">Issue Date</dt><dd class="mt-1 text-sm font-semibold text-slate-700">{{ passportData.issueDate }}</dd></div>
                        <div><dt class="text-xs font-medium text-slate-400">Expiry Date</dt><dd class="mt-1 text-sm font-semibold text-slate-700">{{ passportData.expiryDate }}</dd></div>
                        <div><dt class="text-xs font-medium text-slate-400">Country of Issue</dt><dd class="mt-1 text-sm font-semibold text-slate-700">{{ passportData.issueCountry }}</dd></div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-slate-200 p-5">
                        <h3 class="font-bold text-slate-950">Visas</h3>
                        <Button variant="ghost" size="icon" class="size-8 hover:bg-blue-50 hover:text-blue-700" title="Add Visa"><Plus class="size-4" /></Button>
                    </div>
                    <Table>
                        <TableHeader>
                            <TableRow class="bg-slate-50">
                                <TableHead class="px-5">Visa Type</TableHead>
                                <TableHead class="px-5">Visa No.</TableHead>
                                <TableHead class="px-5">Issue Date</TableHead>
                                <TableHead class="px-5">Expiry</TableHead>
                                <TableHead class="px-5">Country</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="v in passportData.visa" :key="v.id" class="hover:bg-slate-50">
                                <TableCell class="px-5 font-semibold text-slate-900">{{ v.visaType }}</TableCell>
                                <TableCell class="px-5">{{ v.visaNo }}</TableCell>
                                <TableCell class="px-5">{{ v.issueDate }}</TableCell>
                                <TableCell class="px-5">{{ v.expiryDate }}</TableCell>
                                <TableCell class="px-5">{{ v.country }}</TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-slate-200 p-5">
                        <h3 class="font-bold text-slate-950">Permits</h3>
                        <Button variant="ghost" size="icon" class="size-8 hover:bg-blue-50 hover:text-blue-700" title="Add Permit"><Plus class="size-4" /></Button>
                    </div>
                    <Table>
                        <TableHeader>
                            <TableRow class="bg-slate-50">
                                <TableHead class="px-5">Permit Type</TableHead>
                                <TableHead class="px-5">Permit No.</TableHead>
                                <TableHead class="px-5">Issue Date</TableHead>
                                <TableHead class="px-5">Expiry</TableHead>
                                <TableHead class="px-5">Issuing Body</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="p in passportData.permit" :key="p.id" class="hover:bg-slate-50">
                                <TableCell class="px-5 font-semibold text-slate-900">{{ p.permitType }}</TableCell>
                                <TableCell class="px-5">{{ p.permitNo }}</TableCell>
                                <TableCell class="px-5">{{ p.issueDate }}</TableCell>
                                <TableCell class="px-5">{{ p.expiryDate }}</TableCell>
                                <TableCell class="px-5">{{ p.issuingBody }}</TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </div>
            </div>

            <!-- ============ TRAINING ============ -->
            <div v-show="activeTab === 'training'" class="space-y-6">
                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium text-slate-400">Annual Limit</p>
                        <p class="mt-1 text-2xl font-bold text-slate-950">RM 10,000</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium text-slate-400">Used This Year</p>
                        <p class="mt-1 text-2xl font-bold text-rose-600">RM {{ trainingData.reduce((s, t) => s + t.amount, 0).toLocaleString() }}</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium text-slate-400">Balance</p>
                        <p class="mt-1 text-2xl font-bold text-emerald-600">RM {{ (10000 - trainingData.reduce((s, t) => s + t.amount, 0)).toLocaleString() }}</p>
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-slate-200 p-5">
                        <h3 class="font-bold text-slate-950">Training Records</h3>
                        <Button variant="ghost" size="icon" class="size-8 hover:bg-blue-50 hover:text-blue-700" title="Add Training"><Plus class="size-4" /></Button>
                    </div>
                    <Table>
                        <TableHeader>
                            <TableRow class="bg-slate-50">
                                <TableHead class="px-5">Year</TableHead>
                                <TableHead class="px-5">Title</TableHead>
                                <TableHead class="px-5">Amount</TableHead>
                                <TableHead class="px-5">Balance</TableHead>
                                <TableHead class="px-5">Remarks</TableHead>
                                <TableHead class="px-5 text-right">Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="tr in trainingData" :key="tr.id" class="hover:bg-slate-50">
                                <TableCell class="px-5 font-semibold text-slate-900">{{ tr.year }}</TableCell>
                                <TableCell class="px-5">{{ tr.title }}</TableCell>
                                <TableCell class="px-5 text-rose-600 font-medium">RM {{ tr.amount.toLocaleString() }}</TableCell>
                                <TableCell class="px-5 text-emerald-600 font-medium">RM {{ tr.balance.toLocaleString() }}</TableCell>
                                <TableCell class="px-5 text-slate-500">{{ tr.remarks }}</TableCell>
                                <TableCell class="px-5 text-right">
                                    <Button variant="ghost" size="icon" class="size-7 text-rose-600 hover:bg-rose-50" title="Delete"><Trash2 class="size-3.5" /></Button>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </div>
            </div>

            <!-- ============ BENEFIT (Medical Claim) ============ -->
            <div v-show="activeTab === 'benefit'" class="space-y-6">
                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium text-slate-400">Annual Limit</p>
                        <p class="mt-1 text-2xl font-bold text-slate-950">RM {{ benefitData.annualLimit.toLocaleString() }}</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium text-slate-400">Total Used</p>
                        <p class="mt-1 text-2xl font-bold text-rose-600">RM {{ benefitData.used.toLocaleString() }}</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium text-slate-400">Balance</p>
                        <p class="mt-1 text-2xl font-bold text-emerald-600">RM {{ benefitData.balance.toLocaleString() }}</p>
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-slate-200 p-5">
                        <h3 class="font-bold text-slate-950">Medical Claims</h3>
                        <Button variant="ghost" size="icon" class="size-8 hover:bg-blue-50 hover:text-blue-700" title="Add Claim"><Plus class="size-4" /></Button>
                    </div>
                    <Table>
                        <TableHeader>
                            <TableRow class="bg-slate-50">
                                <TableHead class="px-5">Date</TableHead>
                                <TableHead class="px-5">Type</TableHead>
                                <TableHead class="px-5">Hospital</TableHead>
                                <TableHead class="px-5">Patient</TableHead>
                                <TableHead class="px-5">Amount</TableHead>
                                <TableHead class="px-5">Status</TableHead>
                                <TableHead class="px-5 text-right">Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="cl in benefitData.claims" :key="cl.id" class="hover:bg-slate-50">
                                <TableCell class="px-5 font-semibold text-slate-900">{{ cl.date }}</TableCell>
                                <TableCell class="px-5">{{ cl.benefitType }}</TableCell>
                                <TableCell class="px-5">{{ cl.hospital }}</TableCell>
                                <TableCell class="px-5">{{ cl.patient }}</TableCell>
                                <TableCell class="px-5 font-medium">RM {{ cl.amount.toLocaleString() }}</TableCell>
                                <TableCell class="px-5">
                                    <StatusPill :tone="cl.status === 'Approved' ? 'green' : cl.status === 'Pending' ? 'yellow' : 'red'">{{ cl.status }}</StatusPill>
                                </TableCell>
                                <TableCell class="px-5 text-right">
                                    <Button variant="ghost" size="icon" class="size-7 text-blue-600 hover:bg-blue-50" title="View Detail"><Eye class="size-3.5" /></Button>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </div>
            </div>

            <!-- ============ OVERTIME ============ -->
            <div v-show="activeTab === 'overtime'" class="space-y-6">
                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium text-slate-400">Overtime Enabled</p>
                        <div class="mt-2 flex items-center gap-2">
                            <Switch :model-value="overtimeData.enabled" disabled />
                            <span class="text-sm font-semibold" :class="overtimeData.enabled ? 'text-emerald-600' : 'text-slate-400'">{{ overtimeData.enabled ? 'Yes' : 'No' }}</span>
                        </div>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium text-slate-400">Total Hours (YTD)</p>
                        <p class="mt-1 text-2xl font-bold text-slate-950">{{ overtimeData.totalHours }}h</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium text-slate-400">Hours This Month</p>
                        <p class="mt-1 text-2xl font-bold text-blue-600">{{ overtimeData.monthHours }}h</p>
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 p-5">
                        <h3 class="font-bold text-slate-950">Overtime Entries</h3>
                    </div>
                    <Table>
                        <TableHeader>
                            <TableRow class="bg-slate-50">
                                <TableHead class="px-5">Date</TableHead>
                                <TableHead class="px-5">Task</TableHead>
                                <TableHead class="px-5">Start</TableHead>
                                <TableHead class="px-5">End</TableHead>
                                <TableHead class="px-5">Hours</TableHead>
                                <TableHead class="px-5">Minus One</TableHead>
                                <TableHead class="px-5">Status</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="ot in overtimeData.entries" :key="ot.id" class="hover:bg-slate-50">
                                <TableCell class="px-5 font-semibold text-slate-900">{{ ot.date }}</TableCell>
                                <TableCell class="px-5">{{ ot.task }}</TableCell>
                                <TableCell class="px-5">{{ ot.start }}</TableCell>
                                <TableCell class="px-5">{{ ot.end }}</TableCell>
                                <TableCell class="px-5 font-medium">{{ ot.hours }}h</TableCell>
                                <TableCell class="px-5">
                                    <Badge v-if="ot.minusOne" variant="secondary" class="text-xs bg-amber-50 text-amber-700">Yes</Badge>
                                    <Badge v-else variant="outline" class="text-xs text-slate-400">No</Badge>
                                </TableCell>
                                <TableCell class="px-5">
                                    <StatusPill :tone="ot.status === 'Approved' ? 'green' : 'yellow'">{{ ot.status }}</StatusPill>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </div>
            </div>

            <!-- ============ PAY SLIP ============ -->
            <div v-show="activeTab === 'pay-slip'" class="space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-slate-200 p-5">
                        <h3 class="font-bold text-slate-950">Pay Slips</h3>
                        <Button variant="ghost" size="icon" class="size-8 hover:bg-blue-50 hover:text-blue-700" title="Assign Pay Slip"><Plus class="size-4" /></Button>
                    </div>
                    <Table>
                        <TableHeader>
                            <TableRow class="bg-slate-50">
                                <TableHead class="px-5">Month</TableHead>
                                <TableHead class="px-5">Year</TableHead>
                                <TableHead class="px-5">Basic Salary</TableHead>
                                <TableHead class="px-5">Allowances</TableHead>
                                <TableHead class="px-5">Deductions</TableHead>
                                <TableHead class="px-5">Net Pay</TableHead>
                                <TableHead class="px-5">Status</TableHead>
                                <TableHead class="px-5 text-right">Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="ps in payslipData" :key="ps.id" class="hover:bg-slate-50">
                                <TableCell class="px-5 font-semibold text-slate-900">{{ ps.month }}</TableCell>
                                <TableCell class="px-5">{{ ps.year }}</TableCell>
                                <TableCell class="px-5">RM {{ ps.basicSalary.toLocaleString() }}</TableCell>
                                <TableCell class="px-5 text-emerald-600">RM {{ ps.allowances.toLocaleString() }}</TableCell>
                                <TableCell class="px-5 text-rose-600">RM {{ ps.deductions.toLocaleString() }}</TableCell>
                                <TableCell class="px-5 font-bold text-slate-950">RM {{ ps.netPay.toLocaleString() }}</TableCell>
                                <TableCell class="px-5">
                                    <StatusPill :tone="ps.status === 'Published' ? 'green' : 'yellow'">{{ ps.status }}</StatusPill>
                                </TableCell>
                                <TableCell class="px-5 text-right">
                                    <div class="flex justify-end gap-1">
                                        <Button variant="ghost" size="icon" class="size-7 text-blue-600 hover:bg-blue-50" title="View"><Eye class="size-3.5" /></Button>
                                        <Button variant="ghost" size="icon" class="size-7 text-rose-600 hover:bg-rose-50" title="Delete"><Trash2 class="size-3.5" /></Button>
                                    </div>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </div>
            </div>

            <!-- ============ KPI ============ -->
            <div v-show="activeTab === 'kpi'" class="space-y-6">
                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium text-slate-400">Total Score</p>
                        <p class="mt-1 text-2xl font-bold text-slate-950">{{ totalKpiScore }} / {{ totalKpiWeight }}</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium text-slate-400">Performance</p>
                        <p class="mt-1 text-2xl font-bold text-emerald-600">{{ Math.round((totalKpiScore / totalKpiWeight) * 100) }}%</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium text-slate-400">Rating</p>
                        <p class="mt-1 text-2xl font-bold text-blue-600">Excellent</p>
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 p-5">
                        <h3 class="font-bold text-slate-950">KPI Details ({{ kpiData[0]?.year }})</h3>
                    </div>
                    <Table>
                        <TableHeader>
                            <TableRow class="bg-slate-50">
                                <TableHead class="px-5">KPI</TableHead>
                                <TableHead class="px-5">Target</TableHead>
                                <TableHead class="px-5">Achieved</TableHead>
                                <TableHead class="px-5">Weight</TableHead>
                                <TableHead class="px-5">Score</TableHead>
                                <TableHead class="px-5">Status</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="kpi in kpiData" :key="kpi.id" class="hover:bg-slate-50">
                                <TableCell class="px-5 font-semibold text-slate-900">{{ kpi.kpi }}</TableCell>
                                <TableCell class="px-5">{{ kpi.target }}</TableCell>
                                <TableCell class="px-5">{{ kpi.achieved }}</TableCell>
                                <TableCell class="px-5">{{ kpi.weight }}%</TableCell>
                                <TableCell class="px-5 font-medium">{{ kpi.score }} / {{ kpi.weight }}</TableCell>
                                <TableCell class="px-5">
                                    <StatusPill :tone="kpi.status === 'Exceeded' ? 'green' : kpi.status === 'Met Target' ? 'blue' : 'red'">{{ kpi.status }}</StatusPill>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                </div>
            </div>
        </Tabs>
    </HRMSLayout>
</template>
