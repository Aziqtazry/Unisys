<script setup lang="ts">
import { computed, ref, onMounted, onUnmounted } from 'vue';
import {
    EditableArea, EditableInput, EditablePreview, EditableRoot,
    EditableSubmitTrigger, EditableCancelTrigger, EditableEditTrigger,
} from 'reka-ui';
import { Star, Save, Send, Clock, CheckCircle2, ListChecks, CalendarClock, FileText, History, Pencil, Check, X } from '@lucide/vue';
import HRMSLayout from '../../Layouts/HRMSLayout.vue';
import StatusPill from '../../Components/StatusPill.vue';
import { Button } from '@/Shared/Components/ui/button';
import { Label } from '@/Shared/Components/ui/label';
import { Badge } from '@/Shared/Components/ui/badge';
import {
    Select, SelectContent, SelectItem, SelectTrigger, SelectValue,
} from '@/Shared/Components/ui/select';
import { Input } from '@/Shared/Components/ui/input';
import { Progress } from '@/Shared/Components/ui/progress';
import {
    Card, CardContent, CardHeader, CardTitle,
} from '@/Shared/Components/ui/card';
import { ScrollArea } from '@/Shared/Components/ui/scroll-area';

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
    questions: KpiQuestion[];
};

const currentCycle = {
    title: '2026 Mid-Year KPI Review',
    form: 'Academic Staff KPI',
    category: 'Academic Staff',
    dueDate: '30 Jun 2026',
    status: 'Draft' as 'Draft' | 'Submitted' | 'In Review',
};

const kpiSections: KpiSection[] = [
    {
        name: 'Core responsibilities',
        weight: '40%',
        questions: [
            { text: 'Delivers assigned tasks according to agreed KPI timeline.', type: 'Rating scale', required: true, maxScore: '5', helpText: 'Rate consistency, timeliness, and ownership.' },
            { text: 'Maintains quality standards expected for the role.', type: 'Rating scale', required: true, maxScore: '5', helpText: 'Use evidence from work output, audit, or supervisor feedback.' },
        ],
    },
    {
        name: 'Quality and compliance',
        weight: '25%',
        questions: [
            { text: 'Follows university policy, SOP, and documentation requirements.', type: 'Rating scale', required: true, maxScore: '5', helpText: 'Consider attendance, record quality, and process compliance.' },
        ],
    },
    {
        name: 'Teamwork and service',
        weight: '20%',
        questions: [
            { text: 'Provides responsive support to students, staff, or internal customers.', type: 'Rating scale', required: true, maxScore: '5', helpText: 'Service quality can be adapted per category.' },
        ],
    },
    {
        name: 'Development goals',
        weight: '15%',
        questions: [
            { text: 'Describe one professional development achievement during this cycle.', type: 'Long answer', required: false, maxScore: '0', helpText: 'Employees can write evidence, certifications, or learning outcomes.' },
        ],
    },
];

const ratings = ref<Record<string, number>>({});
const textAnswers = ref<Record<string, string>>({});
const remarks = ref('');
const editingKeys = ref<Set<string>>(new Set());

const key = (sectionName: string, questionIndex: number) => `${sectionName}-${questionIndex}`;

for (const section of kpiSections) {
    for (let i = 0; i < section.questions.length; i++) {
        ratings.value[key(section.name, i)] = 0;
        textAnswers.value[key(section.name, i)] = '';
    }
}

const totalQuestions = computed(() => kpiSections.reduce((t, s) => t + s.questions.length, 0));

const isAnswered = (section: KpiSection, i: number) => {
    const k = key(section.name, i);
    if (editingKeys.value.has(k)) return false; // editing = not yet saved
    return (ratings.value[k] !== undefined && ratings.value[k] > 0) || (textAnswers.value[k]?.trim());
};

const answeredCount = computed(() => {
    let count = 0;
    for (const section of kpiSections) {
        for (let i = 0; i < section.questions.length; i++) {
            if (isAnswered(section, i)) count++;
        }
    }
    return count;
});

const progressPercent = computed(() => Math.round((answeredCount.value / totalQuestions.value) * 100));

const sectionStatus = (section: KpiSection) => {
    const answered = section.questions.filter((_, i) => isAnswered(section, i)).length;
    if (answered === section.questions.length) return { label: 'Complete', tone: 'green' as const };
    if (answered > 0) return { label: 'In Progress', tone: 'yellow' as const };
    return { label: 'Pending', tone: 'gray' as const };
};

const missingRequired = computed(() => {
    let count = 0;
    for (const section of kpiSections) {
        for (let i = 0; i < section.questions.length; i++) {
            if (section.questions[i].required && !isAnswered(section, i)) count++;
        }
    }
    return count;
});

const canSubmit = computed(() => missingRequired.value === 0);

const setRating = (sectionName: string, qi: number, star: number) => {
    const k = key(sectionName, qi);
    ratings.value[k] = ratings.value[k] === star ? 0 : star;
};

const setText = (sectionName: string, qi: number, value: string) => {
    textAnswers.value[key(sectionName, qi)] = value;
};

const getText = (sectionName: string, qi: number) => {
    return textAnswers.value[key(sectionName, qi)] ?? '';
};

const onEditStart = (sectionName: string, qi: number) => {
    editingKeys.value.add(key(sectionName, qi));
};

const onEditSubmit = (sectionName: string, qi: number) => {
    editingKeys.value.delete(key(sectionName, qi));
};

const history = [
    { cycle: '2025 Year-End KPI', form: 'Academic Staff KPI', submitted: '12 Dec 2025', result: 'Meets Expectation', tone: 'green' as const },
    { cycle: '2025 Mid-Year KPI', form: 'Academic Staff KPI', submitted: '27 Jun 2025', result: 'Completed', tone: 'blue' as const },
];

// Clear overflow on the SidebarInset <main> so sticky positioning works.
// The layout has TWO <main> elements: the outer layout wrapper and the inner SidebarInset.
// We need to target ALL of them to ensure sticky works.
let clearedEls: HTMLElement[] = [];
let savedOverflows: string[] = [];
onMounted(() => {
    const mains = document.querySelectorAll('main');
    mains.forEach(m => {
        const cs = getComputedStyle(m);
        if (cs.overflow !== 'visible' || cs.overflowY !== 'visible') {
            clearedEls.push(m as HTMLElement);
            savedOverflows.push((m as HTMLElement).style.overflow);
            (m as HTMLElement).style.overflow = 'visible';
        }
    });
});
onUnmounted(() => {
    clearedEls.forEach((el, i) => {
        el.style.overflow = savedOverflows[i];
    });
    clearedEls = [];
    savedOverflows = [];
});
</script>

<template>
    <HRMSLayout title="My KPI">
        <!-- Page header -->
        <div class="flex items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">My KPI</h1>
                <p class="mt-1 text-sm text-muted-foreground">{{ currentCycle.title }} · Due {{ currentCycle.dueDate }}</p>
            </div>
            <Badge variant="outline" class="text-sm">{{ currentCycle.status }}</Badge>
        </div>

        <!-- Two-column: form + sticky sidebar -->
        <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_280px]">
            <!-- Form column -->
            <div class="space-y-6">
                <!-- Cycle banner -->
                <div class="rounded-xl border bg-muted/30 p-5 text-center">
                    <p class="text-xs font-bold uppercase tracking-wide text-primary">{{ currentCycle.category }}</p>
                    <h2 class="mt-1 text-xl font-bold">{{ currentCycle.title }}</h2>
                    <p class="mt-1 text-sm text-muted-foreground">{{ currentCycle.form }} · Due {{ currentCycle.dueDate }}</p>
                </div>

                <!-- Sections -->
                <Card v-for="section in kpiSections" :key="section.name">
                    <CardHeader class="border-b">
                        <div class="flex items-center justify-between gap-3">
                            <CardTitle class="flex items-center gap-3">
                                <span>{{ section.name }}</span>
                                <Badge variant="outline">{{ section.weight }}</Badge>
                            </CardTitle>
                            <StatusPill :tone="sectionStatus(section).tone">{{ sectionStatus(section).label }}</StatusPill>
                        </div>
                    </CardHeader>
                    <CardContent class="space-y-6 pt-6">
                        <div
                            v-for="(question, qi) in section.questions"
                            :key="`${question.text}-${qi}`"
                            class="space-y-3"
                        >
                            <div>
                                <p class="font-semibold text-foreground">
                                    {{ qi + 1 }}. {{ question.text }}
                                    <span v-if="question.required" class="text-destructive">*</span>
                                </p>
                                <p v-if="question.helpText" class="mt-1 text-sm text-muted-foreground">{{ question.helpText }}</p>
                            </div>

                            <!-- Rating scale -->
                            <div v-if="question.type === 'Rating scale'" class="flex flex-col items-center gap-2 py-2">
                                <div class="flex items-center gap-1">
                                    <button
                                        v-for="star in Number(question.maxScore || 5)"
                                        :key="star"
                                        type="button"
                                        class="p-0.5 transition-transform hover:scale-110"
                                        @click="setRating(section.name, qi, star)"
                                    >
                                        <Star
                                            :class="[
                                                'size-7 transition-colors',
                                                star <= (ratings[key(section.name, qi)] || 0)
                                                    ? 'fill-amber-400 text-amber-400'
                                                    : 'text-slate-300'
                                            ]"
                                        />
                                    </button>
                                </div>
                                <div class="flex w-full max-w-[200px] justify-between px-0.5">
                                    <span class="text-[10px] text-muted-foreground">1</span>
                                    <span class="text-[10px] text-muted-foreground">{{ question.maxScore || 5 }}</span>
                                </div>
                            </div>

                            <!-- Yes / No -->
                            <Select
                                v-else-if="question.type === 'Yes / No'"
                                :model-value="getText(section.name, qi)"
                                @update:model-value="setText(section.name, qi, String($event ?? ''))"
                            >
                                <SelectTrigger class="w-full">
                                    <SelectValue placeholder="Select answer" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="Yes">Yes</SelectItem>
                                    <SelectItem value="No">No</SelectItem>
                                </SelectContent>
                            </Select>

                            <!-- Short answer / Number -->
                            <Input
                                v-else-if="question.type === 'Short answer' || question.type === 'Number'"
                                :model-value="getText(section.name, qi)"
                                @update:model-value="setText(section.name, qi, String($event ?? ''))"
                                :type="question.type === 'Number' ? 'number' : 'text'"
                                :placeholder="question.type === 'Number' ? 'Enter number' : 'Enter short answer'"
                            />

                            <!-- Long answer via Editable with save/cancel -->
                            <EditableRoot
                                v-else
                                :model-value="getText(section.name, qi)"
                                @update:model-value="setText(section.name, qi, String($event ?? '')); onEditSubmit(section.name, qi)"
                                @update:state="($event === 'edit') ? onEditStart(section.name, qi) : onEditSubmit(section.name, qi)"
                                :placeholder="'Write your response...'"
                                submit-mode="both"
                                v-slot="{ isEditing }"
                                class="w-full"
                            >
                                <EditableArea as-child>
                                    <div
                                        :class="[
                                            'min-h-[100px] rounded-md px-3 py-2 text-sm transition-colors',
                                            isEditing
                                                ? 'border border-input bg-background ring-2 ring-ring ring-offset-2'
                                                : 'border border-dashed border-input bg-muted/30 hover:bg-muted/50 cursor-text'
                                        ]"
                                    >
                                        <EditablePreview class="block whitespace-pre-wrap py-0.5" />
                                        <EditableInput as-child>
                                            <textarea
                                                class="block min-h-[80px] w-full resize-y bg-transparent outline-none placeholder:text-muted-foreground"
                                            />
                                        </EditableInput>
                                    </div>
                                </EditableArea>
                                <div class="mt-1.5 flex items-center justify-end gap-1.5">
                                    <template v-if="isEditing">
                                        <EditableSubmitTrigger as-child>
                                            <Button variant="default" size="sm">
                                                <Check class="size-3.5" />
                                                Save
                                            </Button>
                                        </EditableSubmitTrigger>
                                        <EditableCancelTrigger as-child>
                                            <Button variant="ghost" size="sm">
                                                <X class="size-3.5" />
                                                Cancel
                                            </Button>
                                        </EditableCancelTrigger>
                                    </template>
                                    <template v-else>
                                        <EditableEditTrigger as-child>
                                            <Button variant="ghost" size="sm">
                                                <Pencil class="size-3.5" />
                                                Edit
                                            </Button>
                                        </EditableEditTrigger>
                                    </template>
                                </div>
                            </EditableRoot>
                        </div>
                    </CardContent>
                </Card>

                <!-- Remarks -->
                <Card>
                    <CardHeader class="border-b">
                        <CardTitle>Remarks</CardTitle>
                    </CardHeader>
                    <CardContent class="pt-6 space-y-4">
                        <div class="space-y-2">
                            <Label for="remarks">Evidence summary or notes for HR</Label>
                            <EditableRoot
                                v-model="remarks"
                                placeholder="Summarise achievements, evidence links, or notes for HR review."
                                submit-mode="both"
                                v-slot="{ isEditing }"
                                class="w-full"
                            >
                                <EditableArea as-child>
                                    <div
                                        :class="[
                                            'min-h-[100px] rounded-md px-3 py-2 text-sm transition-colors',
                                            isEditing
                                                ? 'border border-input bg-background ring-2 ring-ring ring-offset-2'
                                                : 'border border-dashed border-input bg-muted/30 hover:bg-muted/50 cursor-text'
                                        ]"
                                    >
                                        <EditablePreview class="block whitespace-pre-wrap py-0.5" />
                                        <EditableInput as-child>
                                            <textarea
                                                class="block min-h-[80px] w-full resize-y bg-transparent outline-none placeholder:text-muted-foreground"
                                            />
                                        </EditableInput>
                                    </div>
                                </EditableArea>
                                <div class="mt-1.5 flex items-center justify-end gap-1.5">
                                    <template v-if="isEditing">
                                        <EditableSubmitTrigger as-child>
                                            <Button variant="default" size="sm">
                                                <Check class="size-3.5" />
                                                Save
                                            </Button>
                                        </EditableSubmitTrigger>
                                        <EditableCancelTrigger as-child>
                                            <Button variant="ghost" size="sm">
                                                <X class="size-3.5" />
                                                Cancel
                                            </Button>
                                        </EditableCancelTrigger>
                                    </template>
                                    <template v-else>
                                        <EditableEditTrigger as-child>
                                            <Button variant="ghost" size="sm">
                                                <Pencil class="size-3.5" />
                                                Edit
                                            </Button>
                                        </EditableEditTrigger>
                                    </template>
                                </div>
                            </EditableRoot>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <!-- Sticky sidebar -->
            <div class="hidden lg:block">
                <div class="sticky top-[88px] space-y-4">
                    <!-- Progress card -->
                    <Card>
                        <CardHeader class="border-b pb-3">
                            <CardTitle class="flex items-center gap-2 text-sm">
                                <ListChecks class="size-4 text-primary" />
                                Progress
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="pt-4">
                            <Progress :model-value="progressPercent" class="h-2.5" />
                            <div class="mt-3 flex items-center justify-between text-sm">
                                <span class="font-bold tabular-nums">{{ progressPercent }}%</span>
                                <span class="text-muted-foreground tabular-nums">{{ answeredCount }}/{{ totalQuestions }}</span>
                            </div>
                            <p v-if="missingRequired > 0" class="mt-2 text-xs text-rose-600">
                                <Clock class="inline size-3" />
                                {{ missingRequired }} required left
                            </p>
                            <p v-else class="mt-2 text-xs text-emerald-600">
                                <CheckCircle2 class="inline size-3" />
                                All required answered
                            </p>
                        </CardContent>
                    </Card>

                    <!-- Section checklist -->
                    <Card>
                        <CardHeader class="border-b pb-3">
                            <CardTitle class="flex items-center gap-2 text-sm">
                                <FileText class="size-4 text-primary" />
                                Sections
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="pt-3">
                            <div class="space-y-2">
                                <div
                                    v-for="section in kpiSections"
                                    :key="section.name"
                                    class="flex items-center justify-between gap-2 text-sm"
                                >
                                    <span class="truncate text-muted-foreground">{{ section.name }}</span>
                                    <StatusPill :tone="sectionStatus(section).tone">{{ sectionStatus(section).label }}</StatusPill>
                                </div>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Due date -->
                    <Card>
                        <CardContent class="flex items-center gap-3 pt-4">
                            <CalendarClock class="size-5 text-amber-500" />
                            <div>
                                <p class="text-sm font-semibold">{{ currentCycle.dueDate }}</p>
                                <p class="text-xs text-muted-foreground">Submission deadline</p>
                            </div>
                        </CardContent>
                    </Card>

                    <!-- Submit -->
                    <div class="flex flex-col gap-2">
                        <Button :disabled="!canSubmit" class="w-full">
                            <Send class="size-4" />
                            Submit KPI
                        </Button>
                        <Button variant="outline" class="w-full">
                            <Save class="size-4" />
                            Save Draft
                        </Button>
                    </div>

                    <!-- History -->
                    <Card>
                        <CardHeader class="border-b pb-3">
                            <CardTitle class="flex items-center gap-2 text-sm">
                                <History class="size-4 text-primary" />
                                Previous
                            </CardTitle>
                        </CardHeader>
                        <CardContent class="pt-3">
                            <div class="space-y-3">
                                <div
                                    v-for="item in history"
                                    :key="item.cycle"
                                    class="flex items-center justify-between gap-2"
                                >
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-medium text-foreground">{{ item.cycle }}</p>
                                        <p class="text-xs text-muted-foreground">{{ item.submitted }}</p>
                                    </div>
                                    <StatusPill :tone="item.tone">{{ item.result }}</StatusPill>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </div>
    </HRMSLayout>
</template>
