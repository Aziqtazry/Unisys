<script setup lang="ts">
import { Cable, Clock3, DatabaseZap, RefreshCw } from '@lucide/vue';
import HRMSLayout from '../../../Layouts/HRMSLayout.vue';
import StatusPill from '../../../Components/StatusPill.vue';
import { Badge } from '@/Shared/Components/ui/badge';
import { Button } from '@/Shared/Components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/Shared/Components/ui/card';
import { Input } from '@/Shared/Components/ui/input';
import { Label } from '@/Shared/Components/ui/label';
import { Select } from '@/Shared/Components/ui/select';

const devices = [
    { name: 'Main Lobby Attendance Machine', location: 'Administration Block', ip: '192.168.10.45', mode: 'Placeholder', status: 'Not connected', tone: 'gray' as const },
    { name: 'Academic Wing Attendance Machine', location: 'Faculty Building', ip: '192.168.10.46', mode: 'Placeholder', status: 'Planned', tone: 'blue' as const },
];

const rules = [
    { name: 'Default clock-in grace period', value: '15 minutes', description: 'Employees clocking in after the grace period are flagged as late.' },
    { name: 'Missing punch workflow', value: 'Superior review', description: 'Employee correction requests route to superior before HR final review.' },
    { name: 'Leave/overtime cross-check', value: 'Enabled later', description: 'Attendance will cross-check approved leave and overtime records once the database model is wired.' },
];
</script>

<template>
    <HRMSLayout title="Attendance Settings">
        <section class="grid gap-6 xl:grid-cols-[1fr_24rem]">
            <div class="space-y-6">
                <Card>
                    <CardHeader class="flex-row items-center justify-between gap-4 space-y-0">
                        <div>
                            <CardTitle>Attendance machine connection</CardTitle>
                            <p class="mt-1 text-sm text-muted-foreground">Placeholder setup for future biometric/RFID attendance machine integration.</p>
                        </div>
                        <Badge variant="muted">Placeholder</Badge>
                    </CardHeader>
                    <CardContent class="space-y-5">
                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <Label>Integration type</Label>
                                <Select class="mt-2" disabled>
                                    <option>Attendance machine API / SDK</option>
                                </Select>
                            </div>
                            <div>
                                <Label>Sync mode</Label>
                                <Select class="mt-2" disabled>
                                    <option>Scheduled import placeholder</option>
                                </Select>
                            </div>
                        </div>

                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <Label>Device vendor</Label>
                                <Input class="mt-2" value="To be confirmed" disabled />
                            </div>
                            <div>
                                <Label>Employee matching key</Label>
                                <Select class="mt-2" disabled>
                                    <option>Staff number / machine user ID</option>
                                </Select>
                            </div>
                        </div>

                        <div>
                            <Label>API endpoint / connector path</Label>
                            <Input class="mt-2" value="Placeholder until attendance machine model/API is selected" disabled />
                        </div>

                        <div class="rounded-lg bg-muted p-4 text-sm text-muted-foreground">
                            This screen intentionally does not write to the database yet. It marks the required settings surface for attendance-machine integration after the device/vendor decision is confirmed.
                        </div>

                        <div class="flex flex-wrap gap-3">
                            <Button type="button" disabled>
                                <RefreshCw class="h-4 w-4" />
                                Test Sync Later
                            </Button>
                            <Button variant="outline" type="button" disabled>Save Placeholder Settings</Button>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Configured devices</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <div class="overflow-x-auto rounded-lg border border-border">
                            <table class="min-w-full text-left text-sm">
                                <thead class="bg-muted text-xs uppercase tracking-wide text-muted-foreground">
                                    <tr>
                                        <th class="px-4 py-3">Device</th>
                                        <th class="px-4 py-3">Location</th>
                                        <th class="px-4 py-3">IP / Host</th>
                                        <th class="px-4 py-3">Mode</th>
                                        <th class="px-4 py-3">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border">
                                    <tr v-for="device in devices" :key="device.name" class="hover:bg-muted/60">
                                        <td class="px-4 py-4 font-semibold text-foreground">{{ device.name }}</td>
                                        <td class="px-4 py-4 text-muted-foreground">{{ device.location }}</td>
                                        <td class="px-4 py-4 text-xs text-muted-foreground">{{ device.ip }}</td>
                                        <td class="px-4 py-4 text-muted-foreground">{{ device.mode }}</td>
                                        <td class="px-4 py-4"><StatusPill :tone="device.tone">{{ device.status }}</StatusPill></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </CardContent>
                </Card>
            </div>

            <div class="space-y-6">
                <Card class="border-primary/15 bg-primary/5">
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Cable class="h-5 w-5 text-primary" />
                            Integration scope
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-3 text-sm text-muted-foreground">
                        <p>Attendance will eventually connect to physical attendance machines, import punch logs, and map device user IDs to UniSys employees.</p>
                        <div class="rounded-lg bg-background p-4">
                            <p class="font-semibold text-foreground">Keep code flexible</p>
                            <p class="mt-1">The connector should live in a shared HR/Attendance domain service later, not inside the settings page.</p>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <Clock3 class="h-5 w-5 text-amber-600" />
                            Attendance rules
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-3">
                        <div v-for="rule in rules" :key="rule.name" class="rounded-lg border border-border p-4">
                            <div class="flex items-start justify-between gap-3">
                                <p class="font-semibold text-foreground">{{ rule.name }}</p>
                                <Badge variant="outline">{{ rule.value }}</Badge>
                            </div>
                            <p class="mt-2 text-sm text-muted-foreground">{{ rule.description }}</p>
                        </div>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle class="flex items-center gap-2">
                            <DatabaseZap class="h-5 w-5 text-emerald-600" />
                            Future data flow
                        </CardTitle>
                    </CardHeader>
                    <CardContent class="text-sm text-muted-foreground">
                        Machine logs → employee match → attendance record → late/missing punch flags → superior correction review → HR reporting.
                    </CardContent>
                </Card>
            </div>
        </section>
    </HRMSLayout>
</template>
