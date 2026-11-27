<script setup lang="ts">
import { computed, ref } from 'vue';
import {
    Star, Plus, Pencil, Trash2, Search, Settings2,
    Eye, ClipboardList, ChevronRight,
} from '@lucide/vue';
import HRMSLayout from '../../../Layouts/HRMSLayout.vue';
import ModernDateField from '../../../Components/ModernDateField.vue';
import StatCard from '../../../Components/StatCard.vue';
import AppDataCard from '@/Shared/Components/AppDataCard.vue';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';
import { Label } from '@/Shared/Components/ui/label';
import { Textarea } from '@/Shared/Components/ui/textarea';
import { Badge } from '@/Shared/Components/ui/badge';
import { Checkbox } from '@/Shared/Components/ui/checkbox';
import { Switch } from '@/Shared/Components/ui/switch';
import {
    Table, TableBody, TableCell, TableHead, TableHeader, TableRow,
} from '@/Shared/Components/ui/table';
import {
    Select, SelectContent, SelectItem, SelectTrigger, SelectValue,
} from '@/Shared/Components/ui/select';
import {
    Dialog, DialogContent, DialogDescription, DialogFooter,
    DialogHeader, DialogTitle,
} from '@/Shared/Components/ui/dialog';
import {
    Sheet, SheetContent, SheetHeader, SheetTitle, SheetDescription,
} from '@/Shared/Components/ui/sheet';
import {
    Tabs, TabsContent, TabsList, TabsTrigger,
} from '@/Shared/Components/ui/tabs';

type QuestionType = 'Rating scale' | 'Yes / No' | 'Short answer' | 'Long answer' | 'Number';

type KpiQuestion = {
    text: string;
    type: QuestionType;
    required: boolean;
    maxScore: string;
    helpText: string;
};

type KpiSection = {
    name: string;
    weight: string;
    type: string;
    required: boolean;
    questions: KpiQuestion[];
};

type KpiForm = {
    id: number;
    name: string;
    target: string;
    categories: string[];
    cycle: string;
    openDate: string;
    dueDate: string;
    status: 'Open' | 'Draft' | 'Closed' | 'Review';
    sections: KpiSection[];
};

const categories = ['Academic Staff', 'General Staff', 'HR', 'Management', 'Contract Staff'];
const questionTypes: QuestionType[] = ['Rating scale', 'Yes / No', 'Short answer', 'Long answer', 'Number'];
const cycleOptions = ['2026 Mid-Year', '2026 Year-End', 'Probation Review'];

const kpiForms = ref<KpiForm[]>([
    {
        id: 1,
        name: 'Academic Staff KPI',
        target: 'Academic Staff',
        categories: ['Academic Staff'],
        cycle: '2026 Mid-Year',
        openDate: '2026-06-01',
        dueDate: '2026-06-30',
        status: 'Open',
        sections: [
            {
                name: 'Core responsibilities',
                weight: '40%',
                type: 'Rating scale',
                required: true,
                questions: [
                    { text: 'Delivers assigned tasks according to agreed KPI timeline.', type: 'Rating scale', required: true, maxScore: '5', helpText: 'Rate consistency, timeliness, and ownership.' },
                    { text: 'Maintains quality standards expected for the role.', type: 'Rating scale', required: true, maxScore: '5', helpText: 'Use evidence from work output, audit, or supervisor feedback.' },
                ],
            },
            {
                name: 'Quality and compliance',
                weight: '25%',
                type: 'Rating scale',
                required: true,
                questions: [
                    { text: 'Follows university policy, SOP, and documentation requirements.', type: 'Rating scale', required: true, maxScore: '5', helpText: 'Consider attendance, record quality, and process compliance.' },
                ],
            },
            {
                name: 'Teamwork and service',
                weight: '20%',
                type: 'Rating + remarks',
                required: true,
                questions: [
                    { text: 'Provides responsive support to students, staff, or internal customers.', type: 'Rating scale', required: true, maxScore: '5', helpText: 'Service quality can be adapted per category.' },
                ],
            },
            {
                name: 'Development goals',
                weight: '15%',
                type: 'Long answer',
                required: false,
                questions: [
                    { text: 'Describe one professional development achievement during this cycle.', type: 'Long answer', required: false, maxScore: '0', helpText: 'Employees can write evidence, certifications, or learning outcomes.' },
                ],
            },
        ],
    },
    {
        id: 2,
        name: 'General Staff KPI',
        target: 'General Staff',
        categories: ['General Staff'],
        cycle: '2026 Mid-Year',
        openDate: '2026-06-01',
        dueDate: '2026-06-30',
        status: 'Open',
        sections: [
            {
                name: 'Operational duties',
                weight: '50%',
                type: 'Rating scale',
                required: true,
                questions: [
                    { text: 'Completes operational tasks accurately and on schedule.', type: 'Rating scale', required: true, maxScore: '5', helpText: 'Assess task completion rate and accuracy.' },
                ],
            },
            {
                name: 'Professional conduct',
                weight: '50%',
                type: 'Rating scale',
                required: true,
                questions: [
                    { text: 'Demonstrates professionalism and teamwork.', type: 'Rating scale', required: true, maxScore: '5', helpText: 'Consider peer feedback and supervisor observation.' },
                ],
            },
        ],
    },
    {
        id: 3,
        name: 'HR Department KPI',
        target: 'HR',
        categories: ['HR'],
        cycle: '2026 Mid-Year',
        openDate: '2026-06-01',
        dueDate: '2026-06-30',
        status: 'Review',
        sections: [],
    },
]);

// --- Table + filtering ---
const searchQuery = ref('');
const statusFilter = ref<'all' | 'Open' | 'Draft' | 'Closed' | 'Review'>('all');

const filteredForms = computed(() => {
    return kpiForms.value.filter((f) => {
        const matchesSearch = f.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
            f.target.toLowerCase().includes(searchQuery.value.toLowerCase());
        const matchesStatus = statusFilter.value === 'all' || f.status === statusFilter.value;
        return matchesSearch && matchesStatus;
    });
});

const totalQuestions = computed(() => kpiForms.value.reduce((total, form) =>
    total + form.sections.reduce((s, sec) => s + sec.questions.length, 0), 0));

// --- Create/Edit Dialog ---
const dialogOpen = ref(false);
const editingForm = ref<KpiForm | null>(null);
const formData = ref({
    name: '',
    categories: [] as string[],
    cycle: '2026 Mid-Year',
    openDate: '',
    dueDate: '',
    status: 'Draft' as KpiForm['status'],
});

function openAddDialog() {
    editingForm.value = null;
    formData.value = {
        name: '',
        categories: [],
        cycle: '2026 Mid-Year',
        openDate: '',
        dueDate: '',
        status: 'Draft',
    };
    dialogOpen.value = true;
}

function openEditDialog(form: KpiForm) {
    editingForm.value = form;
    formData.value = {
        name: form.name,
        categories: [...form.categories],
        cycle: form.cycle,
        openDate: form.openDate,
        dueDate: form.dueDate,
        status: form.status,
    };
    dialogOpen.value = true;
}

function toggleCategory(cat: string) {
    const idx = formData.value.categories.indexOf(cat);
    if (idx === -1) {
        formData.value.categories.push(cat);
    } else {
        formData.value.categories.splice(idx, 1);
    }
}

function saveForm() {
    if (!formData.value.name.trim() || formData.value.categories.length === 0) return;
    const target = formData.value.categories.join(', ');
    if (editingForm.value) {
        const idx = kpiForms.value.findIndex(f => f.id === editingForm.value!.id);
        if (idx !== -1) {
            kpiForms.value[idx] = {
                ...editingForm.value,
                name: formData.value.name,
                categories: [...formData.value.categories],
                target,
                cycle: formData.value.cycle,
                openDate: formData.value.openDate,
                dueDate: formData.value.dueDate,
                status: formData.value.status,
            };
        }
    } else {
        const newId = Math.max(0, ...kpiForms.value.map(f => f.id)) + 1;
        kpiForms.value.push({
            id: newId,
            name: formData.value.name,
            categories: [...formData.value.categories],
            target,
            cycle: formData.value.cycle,
            openDate: formData.value.openDate,
            dueDate: formData.value.dueDate,
            status: formData.value.status,
            sections: [],
        });
    }
    dialogOpen.value = false;
}

function deleteForm(form: KpiForm) {
    kpiForms.value = kpiForms.value.filter(f => f.id !== form.id);
}

// --- Question Builder Sheet ---
const builderOpen = ref(false);
const builderForm = ref<KpiForm | null>(null);
const builderTab = ref('builder');

const selectedSectionIndex = ref(0);
const draftSectionName = ref('');
const draftSectionWeight = ref('');
const draftQuestionText = ref('');
const draftQuestionType = ref<QuestionType>('Rating scale');
const draftMaxScore = ref('5');
const draftHelpText = ref('');
const draftRequired = ref(true);
const previewScores = ref<Record<string, number>>({});

const builderSections = computed(() => builderForm.value?.sections ?? []);
const selectedSection = computed(() => builderSections.value[selectedSectionIndex.value] ?? builderSections.value[0]);

function openBuilder(form: KpiForm) {
    builderForm.value = form;
    selectedSectionIndex.value = 0;
    builderTab.value = 'builder';
    draftSectionName.value = '';
    draftSectionWeight.value = '';
    draftQuestionText.value = '';
    draftQuestionType.value = 'Rating scale';
    draftMaxScore.value = '5';
    draftHelpText.value = '';
    draftRequired.value = true;
    previewScores.value = {};
    builderOpen.value = true;
}

function selectSection(index: number) {
    selectedSectionIndex.value = index;
}

function addSection() {
    const name = draftSectionName.value.trim();
    const weight = draftSectionWeight.value.trim();
    if (!name || !weight || !builderForm.value) return;
    builderForm.value.sections.push({
        name,
        weight: weight.endsWith('%') ? weight : `${weight}%`,
        type: 'Custom questions',
        required: true,
        questions: [],
    });
    selectedSectionIndex.value = builderForm.value.sections.length - 1;
    draftSectionName.value = '';
    draftSectionWeight.value = '';
}

function removeSection(index: number) {
    builderForm.value?.sections.splice(index, 1);
    if (selectedSectionIndex.value >= builderSections.value.length) {
        selectedSectionIndex.value = Math.max(0, builderSections.value.length - 1);
    }
}

function addQuestion() {
    const text = draftQuestionText.value.trim();
    if (!text || !selectedSection.value) return;
    selectedSection.value.questions.push({
        text,
        type: draftQuestionType.value,
        required: draftRequired.value,
        maxScore: draftMaxScore.value,
        helpText: draftHelpText.value.trim(),
    });
    draftQuestionText.value = '';
    draftHelpText.value = '';
    draftRequired.value = true;
    draftQuestionType.value = 'Rating scale';
    draftMaxScore.value = '5';
}

function removeQuestion(questionIndex: number) {
    selectedSection.value?.questions.splice(questionIndex, 1);
}

function moveSectionUp(index: number) {
    if (index === 0 || !builderForm.value) return;
    const sections = builderForm.value.sections;
    [sections[index - 1], sections[index]] = [sections[index], sections[index - 1]];
    selectedSectionIndex.value = index - 1;
}

function moveSectionDown(index: number) {
    if (index >= builderSections.value.length - 1 || !builderForm.value) return;
    const sections = builderForm.value.sections;
    [sections[index + 1], sections[index]] = [sections[index], sections[index + 1]];
    selectedSectionIndex.value = index + 1;
}

const previewScoreKey = (sectionName: string, questionIndex: number) => `${sectionName}-${questionIndex}`;

const statusVariant = (status: KpiForm['status']) => {
    switch (status) {
        case 'Open': return 'default';
        case 'Draft': return 'secondary';
        case 'Review': return 'outline';
        case 'Closed': return 'secondary';
        default: return 'secondary';
    }
};
</script>

<template>
    <HRMSLayout title="KPI Settings">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">KPI Settings</h1>
                <p class="mt-1 text-sm text-muted-foreground">Define KPI forms, build evaluation sections, and assign them to employee categories.</p>
            </div>
            <Button @click="openAddDialog">
                <Plus class="size-4" />
                Create KPI Form
            </Button>
        </div>

        <!-- Stat cards -->
        <section class="mt-6 grid gap-4 md:grid-cols-4">
            <StatCard label="Active Forms" :value="String(kpiForms.filter(f => f.status === 'Open').length)" helper="currently open" tone="blue" />
            <StatCard label="Total Forms" :value="String(kpiForms.length)" helper="all categories" tone="emerald" />
            <StatCard label="Total Questions" :value="String(totalQuestions)" helper="across all forms" tone="amber" />
            <StatCard label="Categories" :value="String(categories.length)" helper="employee groups" tone="rose" />
        </section>

        <!-- Forms table -->
        <AppDataCard title="KPI Forms" icon="briefcase" variant="section" class="mt-6">
            <template #actions>
                <Badge variant="muted">{{ filteredForms.length }} of {{ kpiForms.length }}</Badge>
            </template>

            <div class="flex flex-wrap items-center gap-3 border-b p-4">
                <div class="relative flex-1 min-w-[200px]">
                    <Search class="absolute left-3 top-1/2 -translate-y-1/2 size-4 text-muted-foreground" />
                    <Input v-model="searchQuery" placeholder="Search by form name or category..." class="pl-9" />
                </div>
                <Select v-model="statusFilter">
                    <SelectTrigger class="w-[160px]">
                        <SelectValue placeholder="All statuses" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all">All statuses</SelectItem>
                        <SelectItem value="Open">Open</SelectItem>
                        <SelectItem value="Draft">Draft</SelectItem>
                        <SelectItem value="Review">Review</SelectItem>
                        <SelectItem value="Closed">Closed</SelectItem>
                    </SelectContent>
                </Select>
            </div>

            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>KPI Form</TableHead>
                        <TableHead>Target Category</TableHead>
                        <TableHead>Cycle</TableHead>
                        <TableHead>Sections</TableHead>
                        <TableHead>Status</TableHead>
                        <TableHead class="text-right">Actions</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="form in filteredForms" :key="form.id" class="group">
                        <TableCell>
                            <button
                                class="font-semibold text-foreground hover:text-primary"
                                @click="openBuilder(form)"
                            >
                                {{ form.name }}
                            </button>
                            <p class="text-xs text-muted-foreground">{{ form.sections.reduce((s, sec) => s + sec.questions.length, 0) }} questions total</p>
                        </TableCell>
                        <TableCell>
                            <div class="flex flex-wrap gap-1">
                                <Badge v-for="cat in form.categories" :key="cat" variant="muted" class="text-xs">{{ cat }}</Badge>
                            </div>
                        </TableCell>
                        <TableCell class="text-sm text-muted-foreground">{{ form.cycle }}</TableCell>
                        <TableCell>
                            <Badge variant="outline">{{ form.sections.length }} sections</Badge>
                        </TableCell>
                        <TableCell>
                            <Badge :variant="statusVariant(form.status)">{{ form.status }}</Badge>
                        </TableCell>
                        <TableCell class="text-right">
                            <div class="flex justify-end gap-1">
                                <Button variant="ghost" size="icon-sm" title="Build questions" @click="openBuilder(form)">
                                    <Settings2 class="size-4" />
                                </Button>
                                <Button variant="ghost" size="icon-sm" title="Edit details" @click="openEditDialog(form)">
                                    <Pencil class="size-4" />
                                </Button>
                                <Button variant="ghost" size="icon-sm" title="Delete" @click="deleteForm(form)">
                                    <Trash2 class="size-4 text-destructive" />
                                </Button>
                            </div>
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="filteredForms.length === 0">
                        <TableCell colspan="6" class="text-center text-muted-foreground py-8">
                            No KPI forms found. Click "Create KPI Form" to add one.
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </AppDataCard>

        <!-- Create/Edit Dialog -->
        <Dialog v-model:open="dialogOpen">
            <DialogContent>
                <DialogHeader>
                    <DialogTitle>{{ editingForm ? 'Edit KPI Form' : 'Create KPI Form' }}</DialogTitle>
                    <DialogDescription>
                        Set up the form basics — name, target employees, cycle, and schedule. You can add questions after creating.
                    </DialogDescription>
                </DialogHeader>

                <div class="space-y-4 py-2">
                    <div class="space-y-2">
                        <Label for="kpi-name">Form name</Label>
                        <Input id="kpi-name" v-model="formData.name" placeholder="e.g. Academic Staff KPI" />
                    </div>

                    <div class="space-y-2">
                        <Label>Assign to employee categories</Label>
                        <p class="text-xs text-muted-foreground">Only employees in the selected categories will see this KPI under My KPI.</p>
                        <div class="mt-1 grid gap-2 sm:grid-cols-2">
                            <label
                                v-for="cat in categories"
                                :key="cat"
                                class="flex items-center gap-3 rounded-lg border p-3 text-sm font-medium cursor-pointer transition hover:bg-accent"
                                :class="formData.categories.includes(cat) ? 'border-primary bg-primary/5' : 'border-input'"
                            >
                                <Checkbox
                                    :model-value="formData.categories.includes(cat)"
                                    @update:model-value="toggleCategory(cat)"
                                />
                                <span>{{ cat }}</span>
                            </label>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <Label for="kpi-cycle">Cycle</Label>
                        <Select v-model="formData.cycle">
                            <SelectTrigger class="w-full">
                                <SelectValue placeholder="Select cycle" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem v-for="c in cycleOptions" :key="c" :value="c">{{ c }}</SelectItem>
                            </SelectContent>
                        </Select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <Label for="kpi-open">Open date</Label>
                            <ModernDateField v-model="formData.openDate" label="Open date" />
                        </div>
                        <div class="space-y-2">
                            <Label for="kpi-due">Due date</Label>
                            <ModernDateField v-model="formData.dueDate" label="Due date" />
                        </div>
                    </div>

                    <div class="space-y-2">
                        <Label for="kpi-status">Status</Label>
                        <Select v-model="formData.status">
                            <SelectTrigger class="w-full">
                                <SelectValue placeholder="Select status" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="Draft">Draft</SelectItem>
                                <SelectItem value="Open">Open</SelectItem>
                                <SelectItem value="Review">Review</SelectItem>
                                <SelectItem value="Closed">Closed</SelectItem>
                            </SelectContent>
                        </Select>
                    </div>
                </div>

                <DialogFooter>
                    <Button variant="outline" @click="dialogOpen = false">Cancel</Button>
                    <Button @click="saveForm" :disabled="!formData.name.trim() || formData.categories.length === 0">
                        {{ editingForm ? 'Update' : 'Create' }}
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>

        <!-- Question Builder Sheet -->
        <Sheet v-model:open="builderOpen">
            <SheetContent side="right" class="w-full sm:max-w-2xl lg:max-w-3xl overflow-y-auto">
                <SheetHeader>
                    <SheetTitle class="flex items-center gap-2">
                        <Settings2 class="size-5 text-primary" />
                        {{ builderForm?.name }}
                    </SheetTitle>
                    <SheetDescription>
                        Build evaluation sections and questions. Employees will answer these in My KPI.
                    </SheetDescription>
                </SheetHeader>

                <Tabs v-model="builderTab" class="mt-4">
                    <TabsList class="w-full">
                        <TabsTrigger value="builder" class="flex-1">
                            <ClipboardList class="size-4 mr-2" />
                            Sections & Questions
                        </TabsTrigger>
                        <TabsTrigger value="preview" class="flex-1">
                            <Eye class="size-4 mr-2" />
                            Employee Preview
                        </TabsTrigger>
                    </TabsList>

                    <!-- Builder Tab -->
                    <TabsContent value="builder" class="mt-4 space-y-4">
                        <!-- Add new section -->
                        <div class="rounded-lg border border-dashed p-4 space-y-3">
                            <p class="text-xs font-bold uppercase tracking-wide text-primary">Add Section</p>
                            <div class="grid gap-3 sm:grid-cols-[1fr_100px]">
                                <div class="space-y-1.5">
                                    <Label class="text-xs">Section name</Label>
                                    <Input v-model="draftSectionName" placeholder="e.g. Teaching & Learning" />
                                </div>
                                <div class="space-y-1.5">
                                    <Label class="text-xs">Weight</Label>
                                    <Input v-model="draftSectionWeight" placeholder="35%" />
                                </div>
                            </div>
                            <Button size="sm" @click="addSection" :disabled="!draftSectionName.trim() || !draftSectionWeight.trim()">
                                <Plus class="size-4" />
                                Add Section
                            </Button>
                        </div>

                        <!-- Section list + question editor -->
                        <div v-if="builderSections.length > 0" class="grid gap-4 lg:grid-cols-[200px_1fr]">
                            <!-- Section sidebar -->
                            <div class="space-y-1.5">
                                <button
                                    v-for="(section, index) in builderSections"
                                    :key="index"
                                    :class="[
                                        'w-full rounded-lg border p-3 text-left transition',
                                        selectedSectionIndex === index
                                            ? 'border-primary bg-primary/5 ring-1 ring-primary/20'
                                            : 'border-border hover:bg-accent',
                                    ]"
                                    @click="selectSection(index)"
                                >
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-semibold">{{ section.name }}</p>
                                            <p class="mt-0.5 text-xs text-muted-foreground">{{ section.questions.length }} Qs</p>
                                        </div>
                                        <Badge variant="outline" class="text-xs shrink-0">{{ section.weight }}</Badge>
                                    </div>
                                </button>
                            </div>

                            <!-- Selected section detail -->
                            <div v-if="selectedSection" class="space-y-4">
                                <!-- Section header -->
                                <div class="flex items-center justify-between gap-2 border-b pb-3">
                                    <div>
                                        <h3 class="font-bold">{{ selectedSection.name }}</h3>
                                        <p class="text-xs text-muted-foreground">Weight {{ selectedSection.weight }} · {{ selectedSection.questions.length }} questions</p>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <Button variant="ghost" size="icon-sm" title="Move up" :disabled="selectedSectionIndex === 0" @click="moveSectionUp(selectedSectionIndex)">
                                            <ChevronRight class="size-4 -rotate-90" />
                                        </Button>
                                        <Button variant="ghost" size="icon-sm" title="Move down" :disabled="selectedSectionIndex >= builderSections.length - 1" @click="moveSectionDown(selectedSectionIndex)">
                                            <ChevronRight class="size-4 rotate-90" />
                                        </Button>
                                        <Button variant="ghost" size="icon-sm" title="Remove section" @click="removeSection(selectedSectionIndex)">
                                            <Trash2 class="size-4 text-destructive" />
                                        </Button>
                                    </div>
                                </div>

                                <!-- Question list -->
                                <div class="space-y-2">
                                    <article
                                        v-for="(question, qi) in selectedSection.questions"
                                        :key="`${question.text}-${qi}`"
                                        class="rounded-lg border bg-muted/30 p-3"
                                    >
                                        <div class="flex items-start justify-between gap-3">
                                            <div class="min-w-0">
                                                <p class="text-sm font-semibold">{{ qi + 1 }}. {{ question.text }}</p>
                                                <p class="mt-1 text-xs text-muted-foreground">
                                                    {{ question.type }}
                                                    <span v-if="question.type === 'Rating scale'"> · Max {{ question.maxScore }}</span>
                                                    · {{ question.required ? 'Required' : 'Optional' }}
                                                </p>
                                                <p v-if="question.helpText" class="mt-2 text-xs text-muted-foreground">{{ question.helpText }}</p>
                                            </div>
                                            <Button variant="ghost" size="icon-sm" title="Remove question" @click="removeQuestion(qi)">
                                                <Trash2 class="size-4 text-destructive" />
                                            </Button>
                                        </div>
                                    </article>
                                    <p v-if="selectedSection.questions.length === 0" class="rounded-lg border border-dashed p-4 text-sm text-muted-foreground text-center">
                                        No questions yet. Add the first one below.
                                    </p>
                                </div>

                                <!-- Add question form -->
                                <div class="rounded-lg border bg-muted/20 p-4 space-y-3">
                                    <p class="text-xs font-bold uppercase tracking-wide text-primary">Add Question</p>
                                    <div class="space-y-1.5">
                                        <Label class="text-xs">Question text</Label>
                                        <Textarea v-model="draftQuestionText" class="min-h-[60px]" placeholder="e.g. Demonstrates effective teaching delivery and student engagement." />
                                    </div>
                                    <div class="grid gap-3 sm:grid-cols-3">
                                        <div class="space-y-1.5">
                                            <Label class="text-xs">Answer type</Label>
                                            <Select v-model="draftQuestionType">
                                                <SelectTrigger class="w-full">
                                                    <SelectValue />
                                                </SelectTrigger>
                                                <SelectContent>
                                                    <SelectItem v-for="t in questionTypes" :key="t" :value="t">{{ t }}</SelectItem>
                                                </SelectContent>
                                            </Select>
                                        </div>
                                        <div class="space-y-1.5">
                                            <Label class="text-xs">Max score</Label>
                                            <Input v-model="draftMaxScore" :disabled="draftQuestionType !== 'Rating scale' && draftQuestionType !== 'Number'" placeholder="5" />
                                        </div>
                                        <div class="flex items-end gap-2 pb-1">
                                            <Switch :model-value="draftRequired" @update:model-value="draftRequired = $event" id="q-required" />
                                            <Label for="q-required" class="text-xs cursor-pointer">Required</Label>
                                        </div>
                                    </div>
                                    <div class="space-y-1.5">
                                        <Label class="text-xs">Help text / scoring guide</Label>
                                        <Input v-model="draftHelpText" placeholder="Tell employees what evidence to use." />
                                    </div>
                                    <Button size="sm" @click="addQuestion" :disabled="!draftQuestionText.trim()">
                                        <Plus class="size-4" />
                                        Add Question
                                    </Button>
                                </div>
                            </div>
                        </div>

                        <!-- Empty state -->
                        <div v-else class="rounded-lg border border-dashed p-8 text-center">
                            <ClipboardList class="mx-auto size-8 text-muted-foreground" />
                            <p class="mt-2 text-sm text-muted-foreground">No sections yet. Add your first section above.</p>
                        </div>
                    </TabsContent>

                    <!-- Preview Tab -->
                    <TabsContent value="preview" class="mt-4 space-y-4">
                        <div v-if="builderSections.length > 0">
                            <article
                                v-for="section in builderSections"
                                :key="`preview-${section.name}`"
                                class="rounded-lg border bg-muted/30 p-4"
                            >
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <h3 class="font-bold">{{ section.name }}</h3>
                                        <p class="text-xs text-muted-foreground">Weight {{ section.weight }}</p>
                                    </div>
                                    <Badge variant="muted">{{ section.questions.length }} Qs</Badge>
                                </div>
                                <div class="mt-3 space-y-3">
                                    <article
                                        v-for="(question, questionIndex) in section.questions"
                                        :key="`preview-${question.text}-${questionIndex}`"
                                        class="rounded-lg border bg-background p-3 text-sm"
                                    >
                                        <span class="block font-semibold">{{ questionIndex + 1 }}. {{ question.text }}</span>
                                        <div v-if="question.type === 'Rating scale'" class="mt-3">
                                            <p class="mb-1.5 text-xs font-semibold uppercase tracking-wide text-muted-foreground">Rate (out of {{ question.maxScore || 5 }})</p>
                                            <div class="flex items-center gap-1">
                                                <button
                                                    v-for="star in Number(question.maxScore || 5)"
                                                    :key="star"
                                                    type="button"
                                                    class="p-0.5 transition-transform hover:scale-110"
                                                    @click="previewScores[previewScoreKey(section.name, questionIndex)] = previewScores[previewScoreKey(section.name, questionIndex)] === star ? 0 : star"
                                                >
                                                    <Star
                                                        :class="[
                                                            'size-5 transition-colors',
                                                            star <= (previewScores[previewScoreKey(section.name, questionIndex)] || 0)
                                                                ? 'fill-amber-400 text-amber-400'
                                                                : 'text-slate-300'
                                                        ]"
                                                    />
                                                </button>
                                            </div>
                                        </div>
                                        <Select v-else-if="question.type === 'Yes / No'" class="mt-3">
                                            <SelectTrigger class="w-full">
                                                <SelectValue placeholder="Select answer" />
                                            </SelectTrigger>
                                            <SelectContent>
                                                <SelectItem value="yes">Yes</SelectItem>
                                                <SelectItem value="no">No</SelectItem>
                                            </SelectContent>
                                        </Select>
                                        <Input
                                            v-else-if="question.type === 'Short answer' || question.type === 'Number'"
                                            class="mt-3"
                                            :placeholder="question.type === 'Number' ? 'Enter number' : 'Enter short answer'"
                                        />
                                        <Textarea v-else class="mt-3 min-h-[60px]" placeholder="Enter remarks" />
                                        <p v-if="question.helpText" class="mt-2 text-xs text-muted-foreground">{{ question.helpText }}</p>
                                    </article>
                                </div>
                            </article>
                        </div>
                        <div v-else class="rounded-lg border border-dashed p-8 text-center">
                            <Eye class="mx-auto size-8 text-muted-foreground" />
                            <p class="mt-2 text-sm text-muted-foreground">Add sections and questions to see the preview.</p>
                        </div>
                    </TabsContent>
                </Tabs>
            </SheetContent>
        </Sheet>
    </HRMSLayout>
</template>
