<script setup lang="ts">
import { Clock3 } from '@lucide/vue';
import { computed, ref, watch } from 'vue';
import { Button } from '@/Shared/Components/ui/button';
import { Card } from '@/Shared/Components/ui/card';
import { Label } from '@/Shared/Components/ui/label';

const props = defineProps<{
    label: string;
    value?: string;
    modelValue?: string;
    helper?: string;
    step?: string | number;
}>();

const emit = defineEmits<{
    (e: 'update:modelValue', value: string): void;
}>();

const selectedValue = ref(props.modelValue ?? props.value ?? '09:00');
const isOpen = ref(false);

const timeOptions = [
    '07:00', '07:30', '08:00', '08:30',
    '09:00', '09:30', '10:00', '10:30',
    '11:00', '11:30', '12:00', '12:30',
    '13:00', '13:30', '14:00', '14:30',
    '15:00', '15:30', '16:00', '16:30',
    '17:00', '17:30', '18:00', '18:30',
    '19:00', '19:30', '20:00', '20:30',
    '21:00', '21:30', '22:00', '22:30',
];

watch(() => props.modelValue, (newValue) => {
    if (newValue && newValue !== selectedValue.value) {
        selectedValue.value = newValue;
    }
});

const formatTime = (value: string) => {
    const [hour, minute] = value.split(':').map(Number);
    const suffix = hour >= 12 ? 'PM' : 'AM';
    const hour12 = hour % 12 || 12;

    return `${hour12}:${String(minute).padStart(2, '0')} ${suffix}`;
};

const displayValue = computed(() => formatTime(selectedValue.value));

const selectTime = (value: string) => {
    selectedValue.value = value;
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
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-700">
                <Clock3 class="h-5 w-5" />
            </span>
            <span class="min-w-0 flex-1">
                <span class="block text-[11px] font-bold uppercase tracking-wide text-muted-foreground">Select time</span>
                <span class="mt-0.5 block text-sm font-semibold text-foreground">{{ displayValue }}</span>
            </span>
        </Button>

        <Card v-if="isOpen" class="absolute left-0 top-full z-40 mt-2 w-72 p-3 shadow-2xl shadow-slate-200/70">
            <div class="flex items-center gap-3 border-b border-border px-2 pb-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-700">
                    <Clock3 class="h-4 w-4" />
                </span>
                <div>
                    <p class="text-sm font-bold text-foreground">Choose time</p>
                    <p class="text-xs text-muted-foreground">30-minute intervals</p>
                </div>
            </div>

            <div class="mt-3 grid max-h-72 grid-cols-2 gap-2 overflow-y-auto pr-1">
                <button
                    v-for="option in timeOptions"
                    :key="option"
                    :class="[
                        'rounded-xl px-3 py-2 text-sm font-semibold transition',
                        option === selectedValue
                            ? 'bg-primary text-primary-foreground shadow-lg shadow-blue-200'
                            : 'bg-muted text-foreground hover:bg-accent',
                    ]"
                    type="button"
                    @click="selectTime(option)"
                >
                    {{ formatTime(option) }}
                </button>
            </div>

            <div class="mt-3 border-t border-border pt-3">
                <Button variant="outline" size="sm" class="w-full" type="button" @click="isOpen = false">Close</Button>
            </div>
        </Card>

        <input type="hidden" :value="selectedValue" />
        <span v-if="helper" class="mt-2 block text-xs text-muted-foreground">{{ helper }}</span>
    </div>
</template>
