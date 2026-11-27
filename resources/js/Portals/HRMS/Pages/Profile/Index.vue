<script setup lang="ts">
import HRMSLayout from '../../Layouts/HRMSLayout.vue';
import ModernDateField from '../../Components/ModernDateField.vue';
import { ref } from 'vue';
import {
    User, Mail, Phone, MapPin, Shield, Briefcase, Calendar, Building2,
    CreditCard, Lock, Clock, Pencil, CheckCircle2,
} from '@lucide/vue';
import AppDataCard from '@/Shared/Components/AppDataCard.vue';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';
import { Label } from '@/Shared/Components/ui/label';
import { Badge } from '@/Shared/Components/ui/badge';
import { Switch } from '@/Shared/Components/ui/switch';
import { Textarea } from '@/Shared/Components/ui/textarea';
import { Avatar, AvatarFallback } from '@/Shared/Components/ui/avatar';
import { Separator } from '@/Shared/Components/ui/separator';
import {
    Tabs, TabsContent, TabsList, TabsTrigger,
} from '@/Shared/Components/ui/tabs';
import {
    Dialog, DialogContent, DialogDescription, DialogFooter,
    DialogHeader, DialogTitle,
} from '@/Shared/Components/ui/dialog';

type ProfileData = {
    name: string;
    staffId: string;
    email: string;
    alternativeEmail: string;
    mobileNo: string;
    alternativePhoneNo: string;
    icPassport: string;
    birthday: string;
    gender: string;
    maritalStatus: string;
    race: string;
    religion: string;
    nationality: string;
    address1: string;
    address2: string;
    postcode: string;
    city: string;
    state: string;
    country: string;
    emergencyContactName: string;
    emergencyContactRelationship: string;
    emergencyContactNumber: string;
    emergencyContactOfficeNumber: string;
    emergencyContactAddress: string;
    department: string;
    position: string;
    jobGrade: string;
    category: string;
    employeeStatus: string;
    dateJoin: string;
    supervisor: string;
    campus: string;
    epfNumber: string;
    socsoNumber: string;
    incomeTaxNumber: string;
    canLecture: boolean;
};

const profile = ref<ProfileData>({
    name: 'Hana Abdullah',
    staffId: 'HR-0042',
    email: 'hana.abdullah@unisys.edu.my',
    alternativeEmail: 'hana.a@gmail.com',
    mobileNo: '+60 12-345 6789',
    alternativePhoneNo: '+60 16-987 6543',
    icPassport: '901234-56-7890',
    birthday: '1990-05-15',
    gender: 'Female',
    maritalStatus: 'Married',
    race: 'Malay',
    religion: 'Islam',
    nationality: 'Malaysian',
    address1: '12, Jalan Melati 3',
    address2: 'Taman Seri Gombak',
    postcode: '53100',
    city: 'Gombak',
    state: 'Selangor',
    country: 'Malaysia',
    emergencyContactName: 'Aminah Abdullah',
    emergencyContactRelationship: 'Mother',
    emergencyContactNumber: '+60 13-222 1111',
    emergencyContactOfficeNumber: '+60 3-6188 1234',
    emergencyContactAddress: '12, Jalan Melati 3, Taman Seri Gombak, 53100 Gombak, Selangor',
    department: 'Human Resources',
    position: 'Senior HR Officer',
    jobGrade: 'N41',
    category: 'Permanent',
    employeeStatus: 'Active',
    dateJoin: '2018-03-01',
    supervisor: 'Farid Rahman',
    campus: 'APEX Kuala Lumpur',
    epfNumber: 'EPF-0012345678',
    socsoNumber: 'SC-20180301-001',
    incomeTaxNumber: 'SG-12345678',
    canLecture: false,
});

const activeTab = ref('overview');

const editDialogOpen = ref(false);
const editingSection = ref('');
const editForm = ref<Record<string, string>>({});

function openEditDialog(section: string) {
    editingSection.value = section;
    if (section === 'personal') {
        editForm.value = {
            name: profile.value.name,
            icPassport: profile.value.icPassport,
            birthday: profile.value.birthday,
            gender: profile.value.gender,
            maritalStatus: profile.value.maritalStatus,
            race: profile.value.race,
            religion: profile.value.religion,
            nationality: profile.value.nationality,
        };
    } else if (section === 'contact') {
        editForm.value = {
            email: profile.value.email,
            alternativeEmail: profile.value.alternativeEmail,
            mobileNo: profile.value.mobileNo,
            alternativePhoneNo: profile.value.alternativePhoneNo,
        };
    } else if (section === 'address') {
        editForm.value = {
            address1: profile.value.address1,
            address2: profile.value.address2,
            postcode: profile.value.postcode,
            city: profile.value.city,
            state: profile.value.state,
            country: profile.value.country,
        };
    } else if (section === 'emergency') {
        editForm.value = {
            emergencyContactName: profile.value.emergencyContactName,
            emergencyContactRelationship: profile.value.emergencyContactRelationship,
            emergencyContactNumber: profile.value.emergencyContactNumber,
            emergencyContactOfficeNumber: profile.value.emergencyContactOfficeNumber,
            emergencyContactAddress: profile.value.emergencyContactAddress,
        };
    }
    editDialogOpen.value = true;
}

function saveProfile() {
    if (editingSection.value === 'personal') {
        profile.value.name = editForm.value.name;
        profile.value.icPassport = editForm.value.icPassport;
        profile.value.birthday = editForm.value.birthday;
        profile.value.gender = editForm.value.gender;
        profile.value.maritalStatus = editForm.value.maritalStatus;
        profile.value.race = editForm.value.race;
        profile.value.religion = editForm.value.religion;
        profile.value.nationality = editForm.value.nationality;
    } else if (editingSection.value === 'contact') {
        profile.value.email = editForm.value.email;
        profile.value.alternativeEmail = editForm.value.alternativeEmail;
        profile.value.mobileNo = editForm.value.mobileNo;
        profile.value.alternativePhoneNo = editForm.value.alternativePhoneNo;
    } else if (editingSection.value === 'address') {
        profile.value.address1 = editForm.value.address1;
        profile.value.address2 = editForm.value.address2;
        profile.value.postcode = editForm.value.postcode;
        profile.value.city = editForm.value.city;
        profile.value.state = editForm.value.state;
        profile.value.country = editForm.value.country;
    } else if (editingSection.value === 'emergency') {
        profile.value.emergencyContactName = editForm.value.emergencyContactName;
        profile.value.emergencyContactRelationship = editForm.value.emergencyContactRelationship;
        profile.value.emergencyContactNumber = editForm.value.emergencyContactNumber;
        profile.value.emergencyContactOfficeNumber = editForm.value.emergencyContactOfficeNumber;
        profile.value.emergencyContactAddress = editForm.value.emergencyContactAddress;
    }
    editDialogOpen.value = false;
}

/* ---- Password change ---- */
const passwordDialogOpen = ref(false);
const passwordForm = ref({ current: '', next: '', confirm: '' });
const passwordError = ref('');

function openPasswordDialog() {
    passwordForm.value = { current: '', next: '', confirm: '' };
    passwordError.value = '';
    passwordDialogOpen.value = true;
}

function savePassword() {
    if (!passwordForm.value.current || !passwordForm.value.next || !passwordForm.value.confirm) {
        passwordError.value = 'All fields are required.';
        return;
    }
    if (passwordForm.value.next !== passwordForm.value.confirm) {
        passwordError.value = 'New password and confirmation do not match.';
        return;
    }
    if (passwordForm.value.next.length < 8) {
        passwordError.value = 'New password must be at least 8 characters.';
        return;
    }
    passwordDialogOpen.value = false;
}

function getInitials(name: string): string {
    return name.split(' ').map(n => n[0]).slice(0, 2).join('').toUpperCase();
}

const recentLogins = [
    { device: 'Chrome on Windows', location: 'Kuala Lumpur, MY', timestamp: '6 Jul 2026, 09:14 AM', current: true },
    { device: 'Safari on iPhone', location: 'Kuala Lumpur, MY', timestamp: '5 Jul 2026, 06:32 PM', current: false },
    { device: 'Chrome on Windows', location: 'Kuala Lumpur, MY', timestamp: '4 Jul 2026, 08:45 AM', current: false },
];
</script>

<template>
    <HRMSLayout title="My Profile">
        <div class="mx-auto max-w-5xl space-y-6">
            <!-- Header card -->
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-col items-start gap-5 sm:flex-row sm:items-center">
                    <Avatar class="size-20 rounded-2xl bg-blue-50">
                        <AvatarFallback class="rounded-2xl bg-blue-50 text-2xl font-bold text-blue-600">
                            {{ getInitials(profile.name) }}
                        </AvatarFallback>
                    </Avatar>
                    <div class="flex-1">
                        <h1 class="text-xl font-bold text-slate-950">{{ profile.name }}</h1>
                        <p class="mt-0.5 text-sm text-slate-500">{{ profile.position }} · {{ profile.department }}</p>
                        <div class="mt-2 flex flex-wrap items-center gap-2">
                            <Badge variant="secondary" class="bg-blue-50 text-blue-700">{{ profile.staffId }}</Badge>
                            <Badge variant="secondary" class="bg-emerald-50 text-emerald-700">{{ profile.employeeStatus }}</Badge>
                            <Badge variant="outline">{{ profile.campus }}</Badge>
                        </div>
                    </div>
                </div>
            </div>

            <Tabs v-model="activeTab" class="w-full">
                <TabsList class="grid w-full grid-cols-2 sm:grid-cols-5">
                    <TabsTrigger value="overview">Overview</TabsTrigger>
                    <TabsTrigger value="personal">Personal</TabsTrigger>
                    <TabsTrigger value="contact">Contact</TabsTrigger>
                    <TabsTrigger value="emergency">Emergency</TabsTrigger>
                    <TabsTrigger value="security">Security</TabsTrigger>
                </TabsList>

                <!-- Overview -->
                <TabsContent value="overview" class="mt-4 space-y-4">
                    <AppDataCard title="Employment Info" icon="briefcase">
                        <template #actions>
                            <span class="text-xs text-slate-400">Read-only</span>
                        </template>
                        <div class="grid grid-cols-1 gap-y-5 gap-x-6 sm:grid-cols-2">
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Staff ID</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.staffId }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Position</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.position }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Department</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.department }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Job Grade</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.jobGrade }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Category</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.category }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Date Joined</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.dateJoin }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Supervisor</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.supervisor }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Campus</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.campus }}</p>
                            </div>
                        </div>
                    </AppDataCard>

                    <AppDataCard title="Statutory Numbers" icon="credit-card">
                        <template #actions>
                            <span class="text-xs text-slate-400">Read-only</span>
                        </template>
                        <div class="grid grid-cols-1 gap-y-5 gap-x-6 sm:grid-cols-3">
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">EPF No.</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.epfNumber }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">SOCSO No.</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.socsoNumber }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Income Tax No.</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.incomeTaxNumber }}</p>
                            </div>
                        </div>
                    </AppDataCard>

                    <AppDataCard title="Quick Summary" icon="user">
                        <div class="grid grid-cols-1 gap-y-5 gap-x-6 sm:grid-cols-2">
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Email</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.email }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Mobile</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.mobileNo }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">IC / Passport</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.icPassport }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Emergency Contact</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.emergencyContactName }} ({{ profile.emergencyContactRelationship }})</p>
                            </div>
                        </div>
                    </AppDataCard>
                </TabsContent>

                <!-- Personal -->
                <TabsContent value="personal" class="mt-4 space-y-4">
                    <AppDataCard title="Personal Information" icon="user">
                        <template #actions>
                            <Button size="sm" variant="outline" @click="openEditDialog('personal')">
                                <Pencil class="mr-1.5 size-3.5" /> Edit
                            </Button>
                        </template>
                        <div class="grid grid-cols-1 gap-y-5 gap-x-6 sm:grid-cols-2">
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Full Name</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.name }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">IC / Passport</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.icPassport }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Date of Birth</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.birthday }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Gender</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.gender }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Marital Status</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.maritalStatus }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Race</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.race }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Religion</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.religion }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Nationality</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.nationality }}</p>
                            </div>
                        </div>
                    </AppDataCard>

                    <AppDataCard title="Home Address" icon="map-pin">
                        <template #actions>
                            <Button size="sm" variant="outline" @click="openEditDialog('address')">
                                <Pencil class="mr-1.5 size-3.5" /> Edit
                            </Button>
                        </template>
                        <div class="grid grid-cols-1 gap-y-5 gap-x-6 sm:grid-cols-2">
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Address Line 1</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.address1 }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Address Line 2</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.address2 }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Postcode</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.postcode }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">City</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.city }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">State</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.state }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Country</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.country }}</p>
                            </div>
                        </div>
                    </AppDataCard>
                </TabsContent>

                <!-- Contact -->
                <TabsContent value="contact" class="mt-4 space-y-4">
                    <AppDataCard title="Contact Details" icon="mail">
                        <template #actions>
                            <Button size="sm" variant="outline" @click="openEditDialog('contact')">
                                <Pencil class="mr-1.5 size-3.5" /> Edit
                            </Button>
                        </template>
                        <div class="grid grid-cols-1 gap-y-5 gap-x-6 sm:grid-cols-2">
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Work Email</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.email }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Alternative Email</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.alternativeEmail }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Mobile No.</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.mobileNo }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Alternative Phone</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.alternativePhoneNo }}</p>
                            </div>
                        </div>
                    </AppDataCard>
                </TabsContent>

                <!-- Emergency -->
                <TabsContent value="emergency" class="mt-4 space-y-4">
                    <AppDataCard title="Emergency Contact" icon="shield">
                        <template #actions>
                            <Button size="sm" variant="outline" @click="openEditDialog('emergency')">
                                <Pencil class="mr-1.5 size-3.5" /> Edit
                            </Button>
                        </template>
                        <div class="grid grid-cols-1 gap-y-5 gap-x-6 sm:grid-cols-2">
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Contact Name</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.emergencyContactName }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Relationship</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.emergencyContactRelationship }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Mobile No.</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.emergencyContactNumber }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Office No.</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.emergencyContactOfficeNumber }}</p>
                            </div>
                            <div class="space-y-1 sm:col-span-2">
                                <p class="text-xs font-medium uppercase tracking-wider text-muted-foreground">Address</p>
                                <p class="text-sm font-semibold text-foreground">{{ profile.emergencyContactAddress }}</p>
                            </div>
                        </div>
                    </AppDataCard>
                </TabsContent>

                <!-- Security -->
                <TabsContent value="security" class="mt-4 space-y-4">
                    <AppDataCard title="Account Security" icon="shield">
                        <div class="space-y-5">
                            <div class="flex items-center justify-between rounded-xl bg-slate-50 p-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex size-9 items-center justify-center rounded-lg bg-blue-100 text-blue-600">
                                        <Lock class="size-4" />
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-900">Password</p>
                                        <p class="text-sm text-slate-500">Last changed 3 months ago</p>
                                    </div>
                                </div>
                                <Button variant="outline" size="sm" @click="openPasswordDialog">Change Password</Button>
                            </div>

                            <Separator />

                            <div class="flex items-center justify-between rounded-xl bg-slate-50 p-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex size-9 items-center justify-center rounded-lg bg-emerald-100 text-emerald-600">
                                        <Briefcase class="size-4" />
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-900">Can Lecture</p>
                                        <p class="text-sm text-slate-500">Allow assignment as course lecturer</p>
                                    </div>
                                </div>
                                <Switch :model-value="profile.canLecture" @update:model-value="profile.canLecture = $event" />
                            </div>
                        </div>
                    </AppDataCard>

                    <AppDataCard title="Recent Login Activity" icon="clock">
                        <div class="space-y-3">
                            <div
                                v-for="login in recentLogins"
                                :key="login.timestamp"
                                class="flex items-center justify-between rounded-xl border border-slate-100 p-4"
                            >
                                <div class="flex items-center gap-3">
                                    <div class="flex size-9 items-center justify-center rounded-lg bg-slate-100 text-slate-500">
                                        <Clock class="size-4" />
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ login.device }}</p>
                                        <p class="text-sm text-slate-500">{{ login.location }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-medium text-slate-700">{{ login.timestamp }}</p>
                                    <Badge v-if="login.current" variant="secondary" class="mt-1 bg-emerald-50 text-emerald-700">
                                        <CheckCircle2 class="mr-1 size-3" /> Current
                                    </Badge>
                                </div>
                            </div>
                        </div>
                    </AppDataCard>
                </TabsContent>
            </Tabs>
        </div>

        <!-- Edit Dialog -->
        <Dialog v-model:open="editDialogOpen">
            <DialogContent class="sm:max-w-[480px]">
                <DialogHeader>
                    <DialogTitle>
                        Edit {{ editingSection === 'personal' ? 'Personal Information' : editingSection === 'contact' ? 'Contact Details' : editingSection === 'address' ? 'Home Address' : 'Emergency Contact' }}
                    </DialogTitle>
                    <DialogDescription>Make changes to your {{ editingSection }} details. Click save when done.</DialogDescription>
                </DialogHeader>

                <div class="space-y-4 py-2">
                    <template v-if="editingSection === 'personal'">
                        <div class="space-y-2">
                            <Label for="edit-name">Full Name</Label>
                            <Input id="edit-name" v-model="editForm.name" />
                        </div>
                        <div class="space-y-2">
                            <Label for="edit-ic">IC / Passport</Label>
                            <Input id="edit-ic" v-model="editForm.icPassport" />
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label for="edit-bday">Date of Birth</Label>
                                <ModernDateField v-model="editForm.birthday" label="Birthday" />
                            </div>
                            <div class="space-y-2">
                                <Label for="edit-gender">Gender</Label>
                                <Input id="edit-gender" v-model="editForm.gender" />
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label for="edit-marital">Marital Status</Label>
                                <Input id="edit-marital" v-model="editForm.maritalStatus" />
                            </div>
                            <div class="space-y-2">
                                <Label for="edit-race">Race</Label>
                                <Input id="edit-race" v-model="editForm.race" />
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label for="edit-religion">Religion</Label>
                                <Input id="edit-religion" v-model="editForm.religion" />
                            </div>
                            <div class="space-y-2">
                                <Label for="edit-nat">Nationality</Label>
                                <Input id="edit-nat" v-model="editForm.nationality" />
                            </div>
                        </div>
                    </template>

                    <template v-else-if="editingSection === 'contact'">
                        <div class="space-y-2">
                            <Label for="edit-email">Work Email</Label>
                            <Input id="edit-email" v-model="editForm.email" type="email" />
                        </div>
                        <div class="space-y-2">
                            <Label for="edit-alt-email">Alternative Email</Label>
                            <Input id="edit-alt-email" v-model="editForm.alternativeEmail" type="email" />
                        </div>
                        <div class="space-y-2">
                            <Label for="edit-mobile">Mobile No.</Label>
                            <Input id="edit-mobile" v-model="editForm.mobileNo" />
                        </div>
                        <div class="space-y-2">
                            <Label for="edit-alt-phone">Alternative Phone</Label>
                            <Input id="edit-alt-phone" v-model="editForm.alternativePhoneNo" />
                        </div>
                    </template>

                    <template v-else-if="editingSection === 'address'">
                        <div class="space-y-2">
                            <Label for="edit-addr1">Address Line 1</Label>
                            <Input id="edit-addr1" v-model="editForm.address1" />
                        </div>
                        <div class="space-y-2">
                            <Label for="edit-addr2">Address Line 2</Label>
                            <Input id="edit-addr2" v-model="editForm.address2" />
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label for="edit-postcode">Postcode</Label>
                                <Input id="edit-postcode" v-model="editForm.postcode" />
                            </div>
                            <div class="space-y-2">
                                <Label for="edit-city">City</Label>
                                <Input id="edit-city" v-model="editForm.city" />
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label for="edit-state">State</Label>
                                <Input id="edit-state" v-model="editForm.state" />
                            </div>
                            <div class="space-y-2">
                                <Label for="edit-country">Country</Label>
                                <Input id="edit-country" v-model="editForm.country" />
                            </div>
                        </div>
                    </template>

                    <template v-else-if="editingSection === 'emergency'">
                        <div class="space-y-2">
                            <Label for="edit-ec-name">Contact Name</Label>
                            <Input id="edit-ec-name" v-model="editForm.emergencyContactName" />
                        </div>
                        <div class="space-y-2">
                            <Label for="edit-ec-rel">Relationship</Label>
                            <Input id="edit-ec-rel" v-model="editForm.emergencyContactRelationship" />
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <Label for="edit-ec-num">Mobile No.</Label>
                                <Input id="edit-ec-num" v-model="editForm.emergencyContactNumber" />
                            </div>
                            <div class="space-y-2">
                                <Label for="edit-ec-office">Office No.</Label>
                                <Input id="edit-ec-office" v-model="editForm.emergencyContactOfficeNumber" />
                            </div>
                        </div>
                        <div class="space-y-2">
                            <Label for="edit-ec-addr">Address</Label>
                            <Textarea id="edit-ec-addr" v-model="editForm.emergencyContactAddress" rows="2" />
                        </div>
                    </template>
                </div>

                <DialogFooter>
                    <Button variant="outline" @click="editDialogOpen = false">Cancel</Button>
                    <Button @click="saveProfile">Save Changes</Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>

        <!-- Password Dialog -->
        <Dialog v-model:open="passwordDialogOpen">
            <DialogContent class="sm:max-w-[400px]">
                <DialogHeader>
                    <DialogTitle>Change Password</DialogTitle>
                    <DialogDescription>Enter your current password and a new one.</DialogDescription>
                </DialogHeader>

                <div class="space-y-4 py-2">
                    <div class="space-y-2">
                        <Label for="pw-current">Current Password</Label>
                        <Input id="pw-current" v-model="passwordForm.current" type="password" />
                    </div>
                    <div class="space-y-2">
                        <Label for="pw-new">New Password</Label>
                        <Input id="pw-new" v-model="passwordForm.next" type="password" />
                    </div>
                    <div class="space-y-2">
                        <Label for="pw-confirm">Confirm New Password</Label>
                        <Input id="pw-confirm" v-model="passwordForm.confirm" type="password" />
                    </div>
                    <p v-if="passwordError" class="text-sm text-red-500">{{ passwordError }}</p>
                </div>

                <DialogFooter>
                    <Button variant="outline" @click="passwordDialogOpen = false">Cancel</Button>
                    <Button @click="savePassword">Update Password</Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </HRMSLayout>
</template>
