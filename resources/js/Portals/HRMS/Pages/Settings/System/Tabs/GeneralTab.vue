<script setup lang="ts">
import { ref } from 'vue';
import { Save, Building2, Workflow, Globe, Bell } from '@lucide/vue';
import AppDataCard from '@/Shared/Components/AppDataCard.vue';
import { Button } from '@/Shared/Components/ui/button';
import { Input } from '@/Shared/Components/ui/input';
import { Label } from '@/Shared/Components/ui/label';
import { Switch } from '@/Shared/Components/ui/switch';
import { Separator } from '@/Shared/Components/ui/separator';

const orgSettings = ref({
    organizationName: 'UniSys College',
    shortName: 'UniSys',
    emailDomain: '@vms.edu.my',
    staffIdPrefix: 'AC-',
    staffIdLength: 4,
});

const workflowSettings = ref({
    requireSupervisorApproval: true,
    requireHRApproval: true,
    allowBackdatedApplications: false,
    backdatedLimitDays: 7,
    autoEscalateAfterDays: 5,
    allowCancellationAfterApproval: true,
});

const portalSettings = ref({
    hepaAccessByDefault: false,
    adminAccessByDefault: false,
    lecturerFlagByDefault: false,
    allowCrossPortalSSO: true,
});

const notificationSettings = ref({
    emailOnSubmission: true,
    emailOnApproval: true,
    emailOnRejection: true,
    reminderBeforeExpiryDays: 3,
});

const saved = ref(false);

function saveSettings() {
    saved.value = true;
    setTimeout(() => { saved.value = false; }, 2500);
}
</script>

<template>
    <div class="mt-2">
        <div class="flex items-center justify-between gap-3 mb-3">
            <div></div>
            <Button @click="saveSettings">
                <Save class="size-4" />
                {{ saved ? 'Saved' : 'Save Changes' }}
            </Button>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <AppDataCard title="Organization Identity" icon="building" variant="section">
                <div class="space-y-4 p-4">
                    <div class="space-y-2">
                        <Label for="org-name">Organization Name</Label>
                        <Input id="org-name" v-model="orgSettings.organizationName" />
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <Label for="org-short">Short Name</Label>
                            <Input id="org-short" v-model="orgSettings.shortName" />
                        </div>
                        <div class="space-y-2">
                            <Label for="org-domain">Email Domain</Label>
                            <Input id="org-domain" v-model="orgSettings.emailDomain" placeholder="@example.edu.my" />
                        </div>
                    </div>
                    <Separator />
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <Label for="org-prefix">Staff ID Prefix</Label>
                            <Input id="org-prefix" v-model="orgSettings.staffIdPrefix" placeholder="e.g. AC-" />
                        </div>
                        <div class="space-y-2">
                            <Label for="org-idlen">Staff ID Number Length</Label>
                            <Input id="org-idlen" v-model.number="orgSettings.staffIdLength" type="number" min="3" max="8" />
                        </div>
                    </div>
                    <p class="text-xs text-muted-foreground">
                        Staff IDs are generated as {{ orgSettings.staffIdPrefix }}{{ '0'.repeat(Math.max(0, orgSettings.staffIdLength - 1)) }}1
                    </p>
                </div>
            </AppDataCard>

            <AppDataCard title="Approval Workflow" icon="workflow" variant="section">
                <div class="space-y-3 p-4">
                    <div class="flex items-center justify-between rounded-lg border p-3">
                        <div>
                            <Label for="wf-supervisor">Supervisor Approval Stage</Label>
                            <p class="text-xs text-muted-foreground">Applications route to the staff's direct supervisor first.</p>
                        </div>
                        <Switch id="wf-supervisor" :model-value="workflowSettings.requireSupervisorApproval" @update:model-value="workflowSettings.requireSupervisorApproval = $event" />
                    </div>
                    <div class="flex items-center justify-between rounded-lg border p-3">
                        <div>
                            <Label for="wf-hr">HR Approval Stage</Label>
                            <p class="text-xs text-muted-foreground">Final approval rests with HR after supervisor sign-off.</p>
                        </div>
                        <Switch id="wf-hr" :model-value="workflowSettings.requireHRApproval" @update:model-value="workflowSettings.requireHRApproval = $event" />
                    </div>
                    <div class="flex items-center justify-between rounded-lg border p-3">
                        <div>
                            <Label for="wf-backdated">Allow Backdated Applications</Label>
                            <p class="text-xs text-muted-foreground">Staff can submit applications dated in the past.</p>
                        </div>
                        <Switch id="wf-backdated" :model-value="workflowSettings.allowBackdatedApplications" @update:model-value="workflowSettings.allowBackdatedApplications = $event" />
                    </div>
                    <div v-if="workflowSettings.allowBackdatedApplications" class="space-y-2 pl-3 border-l-2 ml-1">
                        <Label for="wf-backlimit">Backdated Limit (days)</Label>
                        <Input id="wf-backlimit" v-model.number="workflowSettings.backdatedLimitDays" type="number" min="1" class="max-w-[160px]" />
                    </div>
                    <div class="space-y-2">
                        <Label for="wf-escalate">Auto-Escalate Pending After (days)</Label>
                        <Input id="wf-escalate" v-model.number="workflowSettings.autoEscalateAfterDays" type="number" min="1" class="max-w-[160px]" />
                        <p class="text-xs text-muted-foreground">Pending applications escalate to the next approver after this many days.</p>
                    </div>
                    <div class="flex items-center justify-between rounded-lg border p-3">
                        <div>
                            <Label for="wf-cancel">Allow Cancellation After Approval</Label>
                            <p class="text-xs text-muted-foreground">Staff can request cancellation of approved applications.</p>
                        </div>
                        <Switch id="wf-cancel" :model-value="workflowSettings.allowCancellationAfterApproval" @update:model-value="workflowSettings.allowCancellationAfterApproval = $event" />
                    </div>
                </div>
            </AppDataCard>

            <AppDataCard title="Portal Access Defaults" icon="globe" variant="section">
                <div class="space-y-3 p-4">
                    <p class="text-sm text-muted-foreground">
                        Default flags applied when a new employee account is created. Individual overrides live on the employee record.
                    </p>
                    <div class="flex items-center justify-between rounded-lg border p-3">
                        <div>
                            <Label for="pa-hepa">HEPA Portal Access</Label>
                            <p class="text-xs text-muted-foreground">New staff can access the eACADEMIC HEPA portal by default.</p>
                        </div>
                        <Switch id="pa-hepa" :model-value="portalSettings.hepaAccessByDefault" @update:model-value="portalSettings.hepaAccessByDefault = $event" />
                    </div>
                    <div class="flex items-center justify-between rounded-lg border p-3">
                        <div>
                            <Label for="pa-admin">Admin Portal Access</Label>
                            <p class="text-xs text-muted-foreground">New staff can access the eACADEMIC Admin portal by default.</p>
                        </div>
                        <Switch id="pa-admin" :model-value="portalSettings.adminAccessByDefault" @update:model-value="portalSettings.adminAccessByDefault = $event" />
                    </div>
                    <div class="flex items-center justify-between rounded-lg border p-3">
                        <div>
                            <Label for="pa-lecture">Lecturer Flag</Label>
                            <p class="text-xs text-muted-foreground">New staff are marked as eligible to teach (can_lecture).</p>
                        </div>
                        <Switch id="pa-lecture" :model-value="portalSettings.lecturerFlagByDefault" @update:model-value="portalSettings.lecturerFlagByDefault = $event" />
                    </div>
                    <div class="flex items-center justify-between rounded-lg border p-3">
                        <div>
                            <Label for="pa-sso">Cross-Portal SSO</Label>
                            <p class="text-xs text-muted-foreground">One login session carries across all portals the user can access.</p>
                        </div>
                        <Switch id="pa-sso" :model-value="portalSettings.allowCrossPortalSSO" @update:model-value="portalSettings.allowCrossPortalSSO = $event" />
                    </div>
                </div>
            </AppDataCard>

            <AppDataCard title="Email Notifications" icon="bell" variant="section">
                <div class="space-y-3 p-4">
                    <div class="flex items-center justify-between rounded-lg border p-3">
                        <div>
                            <Label for="nt-submit">On Application Submission</Label>
                            <p class="text-xs text-muted-foreground">Notify approvers when a new application arrives.</p>
                        </div>
                        <Switch id="nt-submit" :model-value="notificationSettings.emailOnSubmission" @update:model-value="notificationSettings.emailOnSubmission = $event" />
                    </div>
                    <div class="flex items-center justify-between rounded-lg border p-3">
                        <div>
                            <Label for="nt-approve">On Approval</Label>
                            <p class="text-xs text-muted-foreground">Notify the applicant when their application is approved.</p>
                        </div>
                        <Switch id="nt-approve" :model-value="notificationSettings.emailOnApproval" @update:model-value="notificationSettings.emailOnApproval = $event" />
                    </div>
                    <div class="flex items-center justify-between rounded-lg border p-3">
                        <div>
                            <Label for="nt-reject">On Rejection</Label>
                            <p class="text-xs text-muted-foreground">Notify the applicant when their application is rejected.</p>
                        </div>
                        <Switch id="nt-reject" :model-value="notificationSettings.emailOnRejection" @update:model-value="notificationSettings.emailOnRejection = $event" />
                    </div>
                    <div class="space-y-2">
                        <Label for="nt-reminder">Reminder Before Leave Expiry (days)</Label>
                        <Input id="nt-reminder" v-model.number="notificationSettings.reminderBeforeExpiryDays" type="number" min="0" class="max-w-[160px]" />
                        <p class="text-xs text-muted-foreground">Remind staff to use carry-forward leave before it expires.</p>
                    </div>
                </div>
            </AppDataCard>
        </div>
    </div>
</template>
