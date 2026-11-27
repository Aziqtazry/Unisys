<script setup lang="ts">
import HRMSLayout from '../../Layouts/HRMSLayout.vue';
import ModernDateField from '../../Components/ModernDateField.vue';
import PageHeader from '../../Components/PageHeader.vue';
import { ref } from 'vue';
import {
    User, Mail, Phone, MapPin, Building2, Briefcase, Calendar,
    CreditCard, Shield, Save, X, ArrowLeft,
} from '@lucide/vue';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';
import { Label } from '@/Shared/Components/ui/label';
import { Switch } from '@/Shared/Components/ui/switch';
import { Separator } from '@/Shared/Components/ui/separator';
import { Textarea } from '@/Shared/Components/ui/textarea';
import {
    Select, SelectContent, SelectGroup, SelectItem,
    SelectTrigger, SelectValue,
} from '@/Shared/Components/ui/select';

const form = ref({
    name: '',
    email: '',
    mobileNo: '',
    alternativePhoneNo: '',
    icPassport: '',
    birthday: '',
    gender: '',
    maritalStatus: '',
    race: '',
    religion: '',
    nationality: 'Malaysian',
    address1: '',
    address2: '',
    postcode: '',
    city: '',
    state: '',
    country: 'Malaysia',
    emergencyContactName: '',
    emergencyContactRelationship: '',
    emergencyContactNumber: '',
    category: '',
    faculty: '',
    department: '',
    position: '',
    jobGrade: '',
    dateJoin: '',
    supervisor: '',
    campus: '',
    epfNumber: '',
    socsoNumber: '',
    incomeTaxNumber: '',
    canLecture: false,
});

const categories = ['Permanent', 'Contract', 'Part-Time', 'Visiting'];
const genders = ['Male', 'Female'];
const maritalStatuses = ['Single', 'Married', 'Divorced', 'Widowed'];
const races = ['Malay', 'Chinese', 'Indian', 'Others'];
const religions = ['Islam', 'Buddhism', 'Christianity', 'Hinduism', 'Others'];
const faculties = [
    'Faculty of Computing',
    'Faculty of Business',
    'Faculty of Engineering',
    'Faculty of Arts',
    'Human Resources',
    'Finance',
    'Operations',
];
const jobGrades = ['N41', 'N44', 'N48', 'N52', 'N54', 'J1', 'J2', 'J3'];

function handleSubmit() {
    // Frontend-only: would submit to backend
    window.location.href = '/hrms/employees';
}
</script>

<template>
    <HRMSLayout title="Add Employee">
        <div class="mb-4">
            <a href="/hrms/employees" class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-blue-700 transition-colors">
                <ArrowLeft class="size-4" />
                Back to Employees
            </a>
        </div>

        <PageHeader
            eyebrow="People"
            title="Add Employee"
            description="Create a new employee record with personal info, contact details, and employment assignment."
        />

        <form @submit.prevent="handleSubmit" class="mt-6 space-y-6">
            <!-- Personal Info -->
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center gap-2">
                    <User class="size-5 text-blue-600" />
                    <h2 class="font-bold text-slate-950">Personal Information</h2>
                </div>
                <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="space-y-1.5">
                        <Label>Full Name <span class="text-rose-500">*</span></Label>
                        <Input v-model="form.name" placeholder="e.g. Dr. Amir Zain" required />
                    </div>
                    <div class="space-y-1.5">
                        <Label>IC / Passport No. <span class="text-rose-500">*</span></Label>
                        <Input v-model="form.icPassport" placeholder="e.g. 850514-14-5678" required />
                    </div>
                    <div class="space-y-1.5">
                        <Label>Birthday</Label>
                        <ModernDateField v-model="form.birthday" label="Date of birth" />
                    </div>
                    <div class="space-y-1.5">
                        <Label>Gender</Label>
                        <Select v-model="form.gender">
                            <SelectTrigger><SelectValue placeholder="Select gender" /></SelectTrigger>
                            <SelectContent>
                                <SelectGroup>
                                    <SelectItem v-for="g in genders" :key="g" :value="g">{{ g }}</SelectItem>
                                </SelectGroup>
                            </SelectContent>
                        </Select>
                    </div>
                    <div class="space-y-1.5">
                        <Label>Marital Status</Label>
                        <Select v-model="form.maritalStatus">
                            <SelectTrigger><SelectValue placeholder="Select status" /></SelectTrigger>
                            <SelectContent>
                                <SelectGroup>
                                    <SelectItem v-for="m in maritalStatuses" :key="m" :value="m">{{ m }}</SelectItem>
                                </SelectGroup>
                            </SelectContent>
                        </Select>
                    </div>
                    <div class="space-y-1.5">
                        <Label>Race</Label>
                        <Select v-model="form.race">
                            <SelectTrigger><SelectValue placeholder="Select race" /></SelectTrigger>
                            <SelectContent>
                                <SelectGroup>
                                    <SelectItem v-for="r in races" :key="r" :value="r">{{ r }}</SelectItem>
                                </SelectGroup>
                            </SelectContent>
                        </Select>
                    </div>
                    <div class="space-y-1.5">
                        <Label>Religion</Label>
                        <Select v-model="form.religion">
                            <SelectTrigger><SelectValue placeholder="Select religion" /></SelectTrigger>
                            <SelectContent>
                                <SelectGroup>
                                    <SelectItem v-for="r in religions" :key="r" :value="r">{{ r }}</SelectItem>
                                </SelectGroup>
                            </SelectContent>
                        </Select>
                    </div>
                    <div class="space-y-1.5">
                        <Label>Nationality</Label>
                        <Input v-model="form.nationality" />
                    </div>
                </div>
            </section>

            <!-- Contact Info -->
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center gap-2">
                    <Mail class="size-5 text-blue-600" />
                    <h2 class="font-bold text-slate-950">Contact Information</h2>
                </div>
                <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="space-y-1.5">
                        <Label>Email <span class="text-rose-500">*</span></Label>
                        <Input v-model="form.email" type="email" placeholder="name@unisys.edu.my" required />
                    </div>
                    <div class="space-y-1.5">
                        <Label>Mobile No. <span class="text-rose-500">*</span></Label>
                        <Input v-model="form.mobileNo" placeholder="+60 12-345 6789" required />
                    </div>
                    <div class="space-y-1.5">
                        <Label>Alternative Phone</Label>
                        <Input v-model="form.alternativePhoneNo" placeholder="+60 16-111 2222" />
                    </div>
                </div>
            </section>

            <!-- Address -->
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center gap-2">
                    <MapPin class="size-5 text-blue-600" />
                    <h2 class="font-bold text-slate-950">Address</h2>
                </div>
                <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="space-y-1.5 lg:col-span-2">
                        <Label>Address Line 1</Label>
                        <Input v-model="form.address1" placeholder="12, Jalan Melati 3" />
                    </div>
                    <div class="space-y-1.5">
                        <Label>Address Line 2</Label>
                        <Input v-model="form.address2" placeholder="Taman Sri Gombak" />
                    </div>
                    <div class="space-y-1.5">
                        <Label>Postcode</Label>
                        <Input v-model="form.postcode" placeholder="53100" />
                    </div>
                    <div class="space-y-1.5">
                        <Label>City</Label>
                        <Input v-model="form.city" placeholder="Gombak" />
                    </div>
                    <div class="space-y-1.5">
                        <Label>State</Label>
                        <Input v-model="form.state" placeholder="Selangor" />
                    </div>
                    <div class="space-y-1.5">
                        <Label>Country</Label>
                        <Input v-model="form.country" />
                    </div>
                </div>
            </section>

            <!-- Emergency Contact -->
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center gap-2">
                    <Shield class="size-5 text-blue-600" />
                    <h2 class="font-bold text-slate-950">Emergency Contact</h2>
                </div>
                <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="space-y-1.5">
                        <Label>Name</Label>
                        <Input v-model="form.emergencyContactName" placeholder="e.g. Siti Aminah" />
                    </div>
                    <div class="space-y-1.5">
                        <Label>Relationship</Label>
                        <Input v-model="form.emergencyContactRelationship" placeholder="e.g. Spouse" />
                    </div>
                    <div class="space-y-1.5">
                        <Label>Phone</Label>
                        <Input v-model="form.emergencyContactNumber" placeholder="+60 13-222 1111" />
                    </div>
                </div>
            </section>

            <!-- Employment Info -->
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center gap-2">
                    <Briefcase class="size-5 text-blue-600" />
                    <h2 class="font-bold text-slate-950">Employment Information</h2>
                </div>
                <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="space-y-1.5">
                        <Label>Category <span class="text-rose-500">*</span></Label>
                        <Select v-model="form.category">
                            <SelectTrigger><SelectValue placeholder="Select category" /></SelectTrigger>
                            <SelectContent>
                                <SelectGroup>
                                    <SelectItem v-for="c in categories" :key="c" :value="c">{{ c }}</SelectItem>
                                </SelectGroup>
                            </SelectContent>
                        </Select>
                    </div>
                    <div class="space-y-1.5">
                        <Label>Faculty / Division <span class="text-rose-500">*</span></Label>
                        <Select v-model="form.faculty">
                            <SelectTrigger><SelectValue placeholder="Select faculty" /></SelectTrigger>
                            <SelectContent>
                                <SelectGroup>
                                    <SelectItem v-for="f in faculties" :key="f" :value="f">{{ f }}</SelectItem>
                                </SelectGroup>
                            </SelectContent>
                        </Select>
                    </div>
                    <div class="space-y-1.5">
                        <Label>Department / Unit</Label>
                        <Input v-model="form.department" placeholder="e.g. Department of Software Engineering" />
                    </div>
                    <div class="space-y-1.5">
                        <Label>Position</Label>
                        <Input v-model="form.position" placeholder="e.g. Senior Lecturer" />
                    </div>
                    <div class="space-y-1.5">
                        <Label>Job Grade <span class="text-rose-500">*</span></Label>
                        <Select v-model="form.jobGrade">
                            <SelectTrigger><SelectValue placeholder="Select grade" /></SelectTrigger>
                            <SelectContent>
                                <SelectGroup>
                                    <SelectItem v-for="g in jobGrades" :key="g" :value="g">{{ g }}</SelectItem>
                                </SelectGroup>
                            </SelectContent>
                        </Select>
                    </div>
                    <div class="space-y-1.5">
                        <Label>Date Joined <span class="text-rose-500">*</span></Label>
                        <ModernDateField v-model="form.dateJoin" label="Date joined" />
                    </div>
                    <div class="space-y-1.5">
                        <Label>Supervisor</Label>
                        <Input v-model="form.supervisor" placeholder="e.g. Prof. Dr. Rahim Sani" />
                    </div>
                    <div class="space-y-1.5">
                        <Label>Campus</Label>
                        <Input v-model="form.campus" placeholder="e.g. APEX Kuala Lumpur" />
                    </div>
                </div>

                <Separator class="my-5" />

                <div class="grid gap-5 sm:grid-cols-3">
                    <div class="space-y-1.5">
                        <Label>EPF Number</Label>
                        <Input v-model="form.epfNumber" placeholder="EPF-0012345678" />
                    </div>
                    <div class="space-y-1.5">
                        <Label>SOCSO Number</Label>
                        <Input v-model="form.socsoNumber" placeholder="SC-20180301-001" />
                    </div>
                    <div class="space-y-1.5">
                        <Label>Income Tax Number</Label>
                        <Input v-model="form.incomeTaxNumber" placeholder="SG-12345678" />
                    </div>
                </div>

                <Separator class="my-5" />

                <div class="flex items-center gap-3">
                    <Switch v-model="form.canLecture" />
                    <div>
                        <Label class="cursor-pointer">Eligible to Lecture</Label>
                        <p class="text-xs text-slate-400">Toggle on if this employee can be assigned as a lecturer.</p>
                    </div>
                </div>
            </section>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3">
                <Button variant="outline" type="button" @click="window.location.href = '/hrms/employees'">
                    <X class="mr-2 size-4" /> Cancel
                </Button>
                <Button type="submit">
                    <Save class="mr-2 size-4" /> Create Employee
                </Button>
            </div>
        </form>
    </HRMSLayout>
</template>
