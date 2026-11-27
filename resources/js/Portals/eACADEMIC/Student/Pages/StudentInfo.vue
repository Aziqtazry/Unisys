<script setup lang="ts">
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import {
    User,
    GraduationCap,
    MapPin,
    Phone,
    CheckCircle2,
} from '@lucide/vue';
import StudentLayout from '../Layouts/StudentLayout.vue';
import { Avatar, AvatarFallback } from '@/Shared/Components/ui/avatar';
import { Card, CardContent } from '@/Shared/Components/ui/card';
import { AppDataCard } from '@/Shared/Components';
import { Item, ItemContent, ItemDescription, ItemMedia, ItemTitle } from '@/Shared/Components/ui/item';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/Shared/Components/ui/tabs';
import { Badge } from '@/Shared/Components/ui/badge';

// Mock Data
const basicInfo = {
    'Student Id': '202314589',
    'Student Name': 'Ahmad Albab Bin Kassim',
    'Phone No': '012-3456789',
    'Gender': 'Male',
    'Citizen Status': 'Citizen',
    'Race': 'Malay',
    'Native Status': 'Bumiputera',
    'Religion': 'Islam',
    'Handicapped': 'No',
    'Blood Type': 'O+',
    'Bank Name': 'Bank Islam',
    'Account No.': '12345678901234'
};

const currentAddress = {
    'Address Line 1': 'No 47, Jalan Cempaka 3/4',
    'Address Line 2': 'Taman Cempaka Saujana',
    'City': 'Seri Kembangan',
    'State': 'Selangor',
    'Postcode': '43300',
    'Country': 'Malaysia'
};

const academicDetails = {
    'Level of Study': 'Degree',
    'Faculty': 'Faculty of Computing',
    'Programme': 'Bachelor of Computer Science (Software Engineering)',
    'Type of Study': 'Full Time',
    'Session Enroll': '2023/2024',
    'Year of Study': 'Year 2',
    'Academic Advisor': 'Dr. Siti Aminah Binti Ahmad',
    'Semester Duration': '6/10'
};

const documentStatus = [
    { name: 'Personal File', submitted: true },
    { name: 'Medical File', submitted: true },
    { name: 'Financial Guarantee Forms', submitted: true }
];

const guardianInfo = {
    father: {
        'Father\'s Name': 'Kassim Bin Selamat',
        'Position': 'Senior Project Manager',
        'Dependents': '4',
        'Address': 'No 12, Jalan Indah 1, Taman Indah, 50000 Kuala Lumpur',
        'Phone (Home)': '03-1234567',
        'Phone (Office)': '03-7654321',
        'Household Income (RM)': 'RM 8,000',
        'Occupation': 'Civil Engineer',
        'Salary Range': 'RM 5,000 - RM 10,000'
    },
    mother: {
        'Mother\'s Name': 'Zaleha Binti Mahmud',
        'Position': '-',
        'Phone (Home)': '019-8765432',
        'Occupation': 'Housewife'
    },
    relative1: {
        'Name': 'Ali Bin Kassim',
        'Relationship': 'Brother',
        'Phone': '011-2233445',
        'Occupation': 'Student'
    },
    relative2: {
        'Name': 'Aminah Binti Kassim',
        'Relationship': 'Sister',
        'Phone': '013-3344556',
        'Occupation': 'Student'
    }
};
</script>

<template>
    <StudentLayout title="Student Info"eyebrow="Main">
        <Head title="Student Info"/>

        <div class="mx-auto space-y-6">
            
            <!-- Header Profile Summary -->
            <Card>
                <CardContent class="p-6">
                    <Item class="border-0 p-0 md:flex-nowrap">
                        <ItemMedia>
                            <Avatar class="size-24 border-4 border-background shadow-sm">
                                <AvatarFallback class="bg-primary/5 text-primary">
                                    <User class="size-10"/>
                                </AvatarFallback>
                            </Avatar>
                        </ItemMedia>
                        <ItemContent class="gap-2">
                            <div class="flex flex-wrap items-center gap-3">
                                <ItemTitle class="text-2xl font-bold tracking-tight">{{ basicInfo['Student Name'] }}</ItemTitle>
                                <Badge variant="secondary">{{ basicInfo['Student Id'] }}</Badge>
                            </div>
                            <ItemDescription class="flex items-center gap-2 text-base">
                                <GraduationCap class="size-4"/>
                                {{ academicDetails['Programme'] }}
                            </ItemDescription>
                            <div class="flex flex-wrap items-center gap-4 text-sm text-muted-foreground pt-1">
                                <span class="flex items-center gap-1.5"><MapPin class="size-3.5"/> {{ currentAddress.City }}, {{ currentAddress.State }}</span>
                                <span class="flex items-center gap-1.5"><Phone class="size-3.5"/> {{ basicInfo['Phone No'] }}</span>
                            </div>
                        </ItemContent>
                    </Item>
                </CardContent>
            </Card>

            <Tabs defaultValue="personal"class="w-full">
                <TabsList class="w-full justify-start border-b rounded-none h-auto p-0 bg-transparent mb-6 overflow-x-auto overflow-y-hidden">
                    <TabsTrigger value="personal"class="data-[state=active]:border-b-2 data-[state=active]:border-primary rounded-none px-6 py-3 font-medium whitespace-nowrap">
                        Personal Details
                    </TabsTrigger>
                    <TabsTrigger value="academic"class="data-[state=active]:border-b-2 data-[state=active]:border-primary rounded-none px-6 py-3 font-medium whitespace-nowrap">
                        Academic Details
                    </TabsTrigger>
                    <TabsTrigger value="guardian"class="data-[state=active]:border-b-2 data-[state=active]:border-primary rounded-none px-6 py-3 font-medium whitespace-nowrap">
                        Guardian Info
                    </TabsTrigger>
                </TabsList>

                <!-- Personal Details Tab -->
                <TabsContent value="personal" class="space-y-6">
                    <AppDataCard title="Basic Information" icon="user">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-y-5 gap-x-6">
                            <div v-for="(value, key) in basicInfo" :key="key" class="space-y-1">
                                <p class="text-xs font-medium text-muted-foreground uppercase tracking-wider">{{ key }}</p>
                                <p class="text-sm font-semibold text-foreground">{{ value }}</p>
                            </div>
                        </div>
                    </AppDataCard>

                    <AppDataCard title="Current Address" icon="home">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-5 gap-x-6">
                            <div v-for="(value, key) in currentAddress" :key="key" class="space-y-1" :class="{ 'sm:col-span-2': key === 'Address Line 1' || key === 'Address Line 2' }">
                                <p class="text-xs font-medium text-muted-foreground uppercase tracking-wider">{{ key }}</p>
                                <p class="text-sm font-semibold text-foreground">{{ value }}</p>
                            </div>
                        </div>
                    </AppDataCard>
                </TabsContent>

                <!-- Academic Details Tab -->
                <TabsContent value="academic" class="space-y-6">
                    <AppDataCard title="Current Enrollment" icon="book">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-y-5 gap-x-6">
                            <div v-for="(value, key) in academicDetails" :key="key" class="space-y-1">
                                <p class="text-xs font-medium text-muted-foreground uppercase tracking-wider">{{ key }}</p>
                                <p class="text-sm font-semibold text-foreground">
                                    {{ value }}
                                </p>
                            </div>
                        </div>
                    </AppDataCard>

                    <AppDataCard title="Document Submission Status" icon="file">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <Item v-for="doc in documentStatus" :key="doc.name" variant="muted" class="shadow-sm hover:bg-muted/50">
                                <ItemMedia>
                                    <CheckCircle2 v-if="doc.submitted" class="size-5 text-emerald-500"/>
                                    <Badge v-else variant="outline" class="size-5 rounded-full p-0"/>
                                </ItemMedia>
                                <ItemContent>
                                    <ItemTitle>{{ doc.name }}</ItemTitle>
                                    <ItemDescription>{{ doc.submitted ? 'Submitted' : 'Missing' }}</ItemDescription>
                                </ItemContent>
                            </Item>
                        </div>
                    </AppDataCard>
                </TabsContent>

                <!-- Guardian Info Tab -->
                <TabsContent value="guardian" class="space-y-6">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <AppDataCard title="Father / Guardian / Spouse Info" icon="briefcase">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-5 gap-x-6">
                                <div v-for="(value, key) in guardianInfo.father" :key="key" class="space-y-1" :class="{'col-span-1 sm:col-span-2': key === 'Address'}">
                                    <p class="text-xs font-medium text-muted-foreground uppercase tracking-wider">{{ key }}</p>
                                    <p class="text-sm font-semibold text-foreground">{{ value }}</p>
                                </div>
                            </div>
                        </AppDataCard>

                        <AppDataCard title="Mother / Guardian Wife's Info" icon="users">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-5 gap-x-6">
                                <div v-for="(value, key) in guardianInfo.mother" :key="key" class="space-y-1">
                                    <p class="text-xs font-medium text-muted-foreground uppercase tracking-wider">{{ key }}</p>
                                    <p class="text-sm font-semibold text-foreground">{{ value }}</p>
                                </div>
                            </div>
                        </AppDataCard>

                        <AppDataCard title="Relative's Information (1)" icon="users">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-5 gap-x-6">
                                <div v-for="(value, key) in guardianInfo.relative1" :key="key" class="space-y-1">
                                    <p class="text-xs font-medium text-muted-foreground uppercase tracking-wider">{{ key }}</p>
                                    <p class="text-sm font-semibold text-foreground">{{ value }}</p>
                                </div>
                            </div>
                        </AppDataCard>

                        <AppDataCard title="Relative's Information (2)" icon="users">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-5 gap-x-6">
                                <div v-for="(value, key) in guardianInfo.relative2" :key="key" class="space-y-1">
                                    <p class="text-xs font-medium text-muted-foreground uppercase tracking-wider">{{ key }}</p>
                                    <p class="text-sm font-semibold text-foreground">{{ value }}</p>
                                </div>
                            </div>
                        </AppDataCard>
                    </div>
                </TabsContent>
            </Tabs>

        </div>
    </StudentLayout>
</template>
