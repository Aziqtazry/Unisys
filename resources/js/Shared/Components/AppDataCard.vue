<script setup lang="ts">
/**
 * Standard data-display card used across student/admin portals for grouped
 * key-value fields. Encapsulates the agreed header/body padding, title
 * size, and grey-strip-with-divider look so every screen has a uniform
 * appearance.
 *
 * Usage:
 *   <AppDataCard title="Basic Information" icon="user">
 *     <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-5 gap-x-6">
 *       <div v-for="(value, key) in data" :key="key" class="space-y-1">
 *         <p class="text-xs font-medium text-muted-foreground uppercase tracking-wider">{{ key }}</p>
 *         <p class="text-sm font-semibold text-foreground">{{ value }}</p>
 *       </div>
 *     </div>
 *   </AppDataCard>
 */
import type { HTMLAttributes } from 'vue'
import { Card, CardContent, CardHeader, CardTitle } from '@/Shared/Components/ui/card'
import {
    User,
    GraduationCap,
    Users,
    Mail,
    Phone,
    MapPin,
    CreditCard,
    Briefcase,
    Building2,
    Calendar,
    Activity,
    BookOpen,
    CheckCircle2,
    FileText,
    Home,
    Megaphone,
    type LucideIcon
} from '@lucide/vue'
import { computed } from 'vue'

const props = withDefaults(defineProps<{
    /** Optional title. If omitted, supply a slot named "title" instead. */
    title?: string
    /**
     * Icon name from a fixed whitelist. Whitelisting keeps the icon set
     * consistent across the app and avoids uncontrolled lucide imports.
     * @default 'user'
     */
    icon?: string
    /**
     * Visual variant:
     *   - 'data' (default): compact header (pt-2.5 pb-2.5), text-lg title.
     *     Used for grouped field/values cards.
     *   - 'section': larger header (pt-3 pb-3), text-xl title.
     *     Used for page-level section headers.
     */
    variant?: 'data' | 'section'
    class?: HTMLAttributes['class']
}>(), {
    title: '',
    icon: 'user',
    variant: 'data',
})

const ICONS: Record<string, LucideIcon> = {
    user: User,
    graduation: GraduationCap,
    users: Users,
    mail: Mail,
    phone: Phone,
    'map-pin': MapPin,
    'credit-card': CreditCard,
    briefcase: Briefcase,
    building: Building2,
    calendar: Calendar,
    activity: Activity,
    book: BookOpen,
    'check-circle': CheckCircle2,
    file: FileText,
    home: Home,
    megaphone: Megaphone,
}

const IconComponent = computed(() => ICONS[props.icon] ?? User)
</script>

<template>
    <Card :class="class">
        <CardHeader
            :class="[
                'border-b bg-muted/5',
                variant === 'section' ? 'pt-3 pb-3' : 'pt-2.5 pb-2.5',
            ]"
        >
            <div class="flex items-start justify-between gap-4">
                <CardTitle
                    :class="[
                        'flex items-center gap-2',
                        variant === 'section' ? 'text-xl tracking-tight' : 'text-lg',
                    ]"
                >
                    <component :is="IconComponent" class="size-4 text-primary" />
                    <slot name="title">{{ title }}</slot>
                </CardTitle>
                <div v-if="$slots.actions" class="shrink-0">
                    <slot name="actions" />
                </div>
            </div>
        </CardHeader>
        <CardContent :class="variant === 'section' ? 'pt-4' : 'pt-1.5'">
            <slot />
        </CardContent>
    </Card>
</template>
