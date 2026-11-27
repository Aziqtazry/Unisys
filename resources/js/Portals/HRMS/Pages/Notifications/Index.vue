<script setup lang="ts">
import HRMSLayout from '../../Layouts/HRMSLayout.vue';
import PageHeader from '../../Components/PageHeader.vue';
import StatCard from '../../Components/StatCard.vue';
import StatusPill from '../../Components/StatusPill.vue';
import { ref, computed } from 'vue';
import { Button } from '@/Shared/Components/ui/button';
import { Badge } from '@/Shared/Components/ui/badge';
import {
    CheckCircle2, Clock, AlertCircle, FileText, CalendarClock,
    ShieldAlert, Megaphone, Bell,
} from '@lucide/vue';

type NotificationType = 'leave' | 'claim' | 'overtime' | 'training' | 'system' | 'document' | 'announcement';
type NotificationStatus = 'unread' | 'read' | 'action';

interface Notification {
    id: string;
    type: NotificationType;
    status: NotificationStatus;
    title: string;
    message: string;
    timestamp: string;
    actionLabel?: string;
}

const notifications = ref<Notification[]>([
    {
        id: 'N-001', type: 'leave', status: 'action',
        title: 'Leave Approval Required',
        message: 'Nur Aisyah requested Annual Leave for 10-12 Jun 2026 (3 days). Awaiting your decision.',
        timestamp: '6 Jul 2026, 09:32 AM',
        actionLabel: 'Review Application',
    },
    {
        id: 'N-002', type: 'claim', status: 'action',
        title: 'Medical Claim Verification',
        message: 'Ravi Kumar submitted a medical claim for RM 84.50. Receipt needs HR verification.',
        timestamp: '6 Jul 2026, 08:15 AM',
        actionLabel: 'Verify Claim',
    },
    {
        id: 'N-003', type: 'document', status: 'unread',
        title: 'Contract Expiring',
        message: 'Daniel Tan\'s employment contract expires in 30 days. Review renewal options.',
        timestamp: '5 Jul 2026, 04:48 PM',
        actionLabel: 'View Employee',
    },
    {
        id: 'N-004', type: 'overtime', status: 'unread',
        title: 'Overtime Submitted',
        message: 'Siti Mariam submitted overtime for 09 Jun 2026, 6:00 PM - 9:00 PM (3 hours).',
        timestamp: '5 Jul 2026, 10:22 AM',
    },
    {
        id: 'N-005', type: 'system', status: 'read',
        title: 'Password Changed',
        message: 'Your account password was changed successfully on 4 Jul 2026.',
        timestamp: '4 Jul 2026, 02:14 PM',
    },
    {
        id: 'N-006', type: 'training', status: 'read',
        title: 'Training Approved',
        message: 'Melissa Wong\'s training application for "Excel for Finance" was approved.',
        timestamp: '3 Jul 2026, 11:30 AM',
    },
    {
        id: 'N-007', type: 'announcement', status: 'read',
        title: 'Public Holiday Reminder',
        message: 'Hari Raya Haji on 17 Jun 2026 (Tuesday). Office will be closed.',
        timestamp: '2 Jul 2026, 09:00 AM',
    },
]);

const filter = ref<'all' | NotificationStatus>('all');

const filtered = computed(() => {
    if (filter.value === 'all') return notifications.value;
    return notifications.value.filter(n => n.status === filter.value);
});

const unreadCount = computed(() => notifications.value.filter(n => n.status === 'unread' || n.status === 'action').length);
const actionCount = computed(() => notifications.value.filter(n => n.status === 'action').length);
const readCount = computed(() => notifications.value.filter(n => n.status === 'read').length);

const stats = [
    { label: 'Unread', value: String(unreadCount.value), helper: 'New notifications', tone: 'blue' as const },
    { label: 'Action Required', value: String(actionCount.value), helper: 'Needs your response', tone: 'rose' as const },
    { label: 'Total', value: String(notifications.value.length), helper: 'All notifications', tone: 'emerald' as const },
];

const TYPE_ICON: Record<NotificationType, typeof Bell> = {
    leave: CalendarClock,
    claim: FileText,
    overtime: Clock,
    training: CheckCircle2,
    system: ShieldAlert,
    document: AlertCircle,
    announcement: Megaphone,
};

const TYPE_TONE: Record<NotificationType, string> = {
    leave: 'bg-blue-100 text-blue-600',
    claim: 'bg-emerald-100 text-emerald-600',
    overtime: 'bg-amber-100 text-amber-600',
    training: 'bg-violet-100 text-violet-600',
    system: 'bg-slate-100 text-slate-500',
    document: 'bg-rose-100 text-rose-600',
    announcement: 'bg-indigo-100 text-indigo-600',
};

function getTypeIcon(type: NotificationType) {
    return TYPE_ICON[type] ?? Bell;
}

function getTypeIconClass(type: NotificationType) {
    return TYPE_TONE[type] ?? TYPE_TONE.system;
}

function markAsRead(id: string) {
    const n = notifications.value.find(x => x.id === id);
    if (n) n.status = 'read';
}

function markAllRead() {
    notifications.value.forEach(n => {
        if (n.status !== 'read') n.status = 'read';
    });
}
</script>

<template>
    <HRMSLayout title="Notifications">
        <PageHeader
            eyebrow="Notifications"
            title="Notifications"
            description="Track HR alerts, approval assignments, profile reminders, and staff-facing updates."
            primary-action="Mark All Read"
        />

        <section class="grid gap-4 md:grid-cols-3">
            <StatCard
                v-for="stat in stats"
                :key="stat.label"
                :label="stat.label"
                :value="stat.value"
                :helper="stat.helper"
                :tone="stat.tone"
            />
        </section>

        <section class="mt-6 rounded-2xl border border-slate-200 bg-white shadow-sm">
            <!-- Filter bar -->
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 p-5">
                <div class="flex flex-wrap gap-2">
                    <Button
                        v-for="opt in [
                            { val: 'all', label: 'All', count: notifications.length },
                            { val: 'action', label: 'Action Required', count: actionCount },
                            { val: 'unread', label: 'Unread', count: unreadCount },
                            { val: 'read', label: 'Read', count: readCount },
                        ]"
                        :key="opt.val"
                        :variant="filter === opt.val ? 'default' : 'outline'"
                        size="sm"
                        @click="filter = opt.val as any"
                    >
                        {{ opt.label }}
                        <Badge variant="secondary" class="ml-1.5" :class="filter === opt.val ? 'bg-white/20 text-white' : ''">
                            {{ opt.count }}
                        </Badge>
                    </Button>
                </div>
                <div class="flex items-center gap-3">
                    <input
                        class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none ring-blue-100 placeholder:text-slate-400 focus:ring-4"
                        placeholder="Search notifications..."
                    />
                    <Button variant="outline" size="sm" @click="markAllRead" :disabled="unreadCount === 0">
                        <CheckCircle2 class="mr-1.5 size-3.5" /> Mark All Read
                    </Button>
                </div>
            </div>

            <!-- Notification list -->
            <div class="divide-y divide-slate-100">
                <div
                    v-for="n in filtered"
                    :key="n.id"
                    class="flex items-start gap-4 p-5 transition-colors hover:bg-slate-50"
                    :class="{ 'bg-blue-50/30': n.status !== 'read' }"
                >
                    <!-- Icon -->
                    <div class="flex size-10 shrink-0 items-center justify-center rounded-xl"
                         :class="getTypeIconClass(n.type)">
                        <component :is="getTypeIcon(n.type)" class="size-5" />
                    </div>

                    <!-- Content -->
                    <div class="min-w-0 flex-1">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <p class="font-semibold text-slate-950">{{ n.title }}</p>
                                    <span
                                        v-if="n.status === 'action'"
                                        class="size-2 rounded-full bg-rose-500"
                                    />
                                    <span
                                        v-else-if="n.status === 'unread'"
                                        class="size-2 rounded-full bg-blue-500"
                                    />
                                </div>
                                <p class="mt-1 text-sm text-slate-500">{{ n.message }}</p>
                                <p class="mt-1.5 text-xs text-slate-400">{{ n.timestamp }}</p>
                            </div>
                            <StatusPill
                                v-if="n.status === 'action'"
                                tone="red"
                            >Action Needed</StatusPill>
                            <StatusPill
                                v-else-if="n.status === 'unread'"
                                tone="blue"
                            >New</StatusPill>
                        </div>

                        <!-- Action button -->
                        <div
                            v-if="n.actionLabel && n.status !== 'read'"
                            class="mt-3 flex gap-2"
                        >
                            <a
                                href="#"
                                class="text-sm font-semibold text-blue-700 hover:text-blue-800"
                                @click.prevent="markAsRead(n.id)"
                            >{{ n.actionLabel }}</a>
                            <span class="text-slate-300">·</span>
                            <button
                                class="text-sm text-slate-500 hover:text-slate-700"
                                @click="markAsRead(n.id)"
                            >Dismiss</button>
                        </div>
                    </div>
                </div>

                <!-- Empty state -->
                <div
                    v-if="filtered.length === 0"
                    class="flex flex-col items-center justify-center py-16 text-center"
                >
                    <div class="flex size-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                        <Bell class="size-6" />
                    </div>
                    <p class="mt-4 font-semibold text-slate-900">No notifications</p>
                    <p class="mt-1 text-sm text-slate-500">You're all caught up.</p>
                </div>
            </div>
        </section>
    </HRMSLayout>
</template>
