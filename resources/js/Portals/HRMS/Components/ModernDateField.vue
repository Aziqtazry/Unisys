<script setup lang="ts">
import { CalendarDays, ChevronLeft, ChevronRight } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import { Button } from '@/Shared/Components/ui/button';
import { Card } from '@/Shared/Components/ui/card';
import { Label } from '@/Shared/Components/ui/label';

const props = defineProps<{
    label: string;
    value?: string;
    modelValue?: string;
    helper?: string;
    min?: string;
    max?: string;
}>();

const emit = defineEmits<{
    (e: 'update:modelValue', value: string): void;
}>();

const today = new Date();
const selectedValue = ref(props.modelValue ?? props.value ?? today.toISOString().slice(0, 10));
const isOpen = ref(false);
const visibleMonth = ref(new Date(`${selectedValue.value}T00:00:00`));

const monthFormatter = new Intl.DateTimeFormat('en-MY', { month: 'long', year: 'numeric' });
const displayFormatter = new Intl.DateTimeFormat('en-MY', { day: '2-digit', month: 'short', year: 'numeric' });
const weekdays = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

const selectedDate = computed(() => new Date(`${selectedValue.value}T00:00:00`));
const displayValue = computed(() => displayFormatter.format(selectedDate.value));
const visibleMonthLabel = computed(() => monthFormatter.format(visibleMonth.value));

const calendarDays = computed(() => {
    const year = visibleMonth.value.getFullYear();
    const month = visibleMonth.value.getMonth();
    const firstDay = new Date(year, month, 1);
    const lastDay = new Date(year, month + 1, 0);
    const days: Array<{ date: Date; value: string; label: number; isSelected: boolean; isToday: boolean } | null> = [];

    for (let index = 0; index < firstDay.getDay(); index += 1) {
        days.push(null);
    }

    for (let day = 1; day <= lastDay.getDate(); day += 1) {
        const date = new Date(year, month, day);
        const value = date.toISOString().slice(0, 10);

        days.push({
            date,
            value,
            label: day,
            isSelected: value === selectedValue.value,
            isToday: value === today.toISOString().slice(0, 10),
        });
    }

    return days;
});

const moveMonth = (step: number) => {
    visibleMonth.value = new Date(visibleMonth.value.getFullYear(), visibleMonth.value.getMonth() + step, 1);
};

watch(() => props.modelValue, (newValue) => {
    if (newValue && newValue !== selectedValue.value) {
        selectedValue.value = newValue;
        visibleMonth.value = new Date(`${newValue}T00:00:00`);
    }
});

const selectDate = (value: string) => {
    selectedValue.value = value;
    visibleMonth.value = new Date(`${value}T00:00:00`);
    isOpen.value = false;
    emit('update:modelValue', value);
};
</script>

<template>
    <div class="relative">
        <Label>{{ label }}</Label>
        <Button
            variant="outline"
            class="mt-2 h-auto w-full justify-start gap-3 rounded-xl px-4 py-3 text-left"
            type="button"
            @click="isOpen = !isOpen"
        >
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary">
                <CalendarDays class="h-5 w-5" />
            </span>
            <span class="min-w-0 flex-1">
                <span class="block text-[11px] font-bold uppercase tracking-wide text-muted-foreground">Select date</span>
                <span class="mt-0.5 block text-sm font-semibold text-foreground">{{ displayValue }}</span>
            </span>
        </Button>

        <Card v-if="isOpen" class="absolute left-0 top-full z-40 mt-2 w-[22rem] max-w-[calc(100vw-2rem)] p-4 shadow-2xl shadow-slate-200/70">
            <div class="flex items-center justify-between gap-3">
                <Button variant="outline" size="icon" type="button" @click="moveMonth(-1)">
                    <ChevronLeft class="h-4 w-4" />
                </Button>
                <p class="text-sm font-bold text-foreground">{{ visibleMonthLabel }}</p>
                <Button variant="outline" size="icon" type="button" @click="moveMonth(1)">
                    <ChevronRight class="h-4 w-4" />
                </Button>
            </div>

            <div class="mt-4 grid grid-cols-7 gap-1 text-center text-[11px] font-bold uppercase tracking-wide text-muted-foreground">
                <span v-for="weekday in weekdays" :key="weekday">{{ weekday }}</span>
            </div>

            <div class="mt-2 grid grid-cols-7 gap-1">
                <template v-for="(day, index) in calendarDays" :key="day?.value ?? `empty-${index}`">
                    <span v-if="!day" />
                    <button
                        v-else
                        :class="[
                            'flex h-10 items-center justify-center rounded-xl text-sm font-semibold transition',
                            day.isSelected
                                ? 'bg-primary text-primary-foreground shadow-lg shadow-blue-200'
                                : day.isToday
                                    ? 'bg-primary/10 text-primary hover:bg-primary/15'
                                    : 'text-foreground hover:bg-accent hover:text-accent-foreground',
                        ]"
                        type="button"
                        @click="selectDate(day.value)"
                    >
                        {{ day.label }}
                    </button>
                </template>
            </div>

            <div class="mt-4 flex items-center justify-between border-t border-border pt-3">
                <Button variant="ghost" size="sm" type="button" @click="isOpen = false">Cancel</Button>
                <Button size="sm" type="button" @click="selectDate(today.toISOString().slice(0, 10))">Today</Button>
            </div>
        </Card>

        <input type="hidden" :value="selectedValue" />
        <span v-if="helper" class="mt-2 block text-xs text-muted-foreground">{{ helper }}</span>
    </div>
</template>
