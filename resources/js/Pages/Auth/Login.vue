<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Button } from '@/Shared/Components/ui/button';
import { Checkbox } from '@/Shared/Components/ui/checkbox';
import { Input } from '@/Shared/Components/ui/input';
import { Label } from '@/Shared/Components/ui/label';

defineProps<{
    canResetPassword?: boolean;
    status?: string;
}>();

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

function submit() {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
}
</script>

<template>
    <Head title="Sign In" />

    <div class="flex min-h-screen">
        <!-- Left brand panel -->
        <div class="hidden w-1/2 flex-col justify-between bg-slate-900 p-12 text-white lg:flex">
            <div class="flex items-center gap-3">
                <div class="flex size-10 items-center justify-center rounded-xl bg-blue-600 font-bold">U</div>
                <div>
                    <p class="font-bold tracking-tight">UniSys</p>
                    <p class="text-xs text-slate-400">Campus Management Suite</p>
                </div>
            </div>
            <div>
                <h1 class="text-4xl font-bold leading-tight tracking-tight">
                    One sign-in.<br />Every portal.
                </h1>
                <p class="mt-4 max-w-md text-slate-400">
                    HRMS, eACADEMIC Admin, HEPA, and Student portals — unified under a single account with role-based access.
                </p>
            </div>
            <p class="text-xs text-slate-500">UniSys Campus Management Suite</p>
        </div>

        <!-- Right form panel -->
        <div class="flex w-full items-center justify-center bg-slate-50 px-6 lg:w-1/2">
            <div class="w-full max-w-sm">
                <div class="mb-8 flex items-center gap-3 lg:hidden">
                    <div class="flex size-10 items-center justify-center rounded-xl bg-blue-600 font-bold text-white">U</div>
                    <p class="text-lg font-bold tracking-tight">UniSys</p>
                </div>

                <h2 class="text-2xl font-bold tracking-tight text-slate-950">Sign in</h2>
                <p class="mt-1 text-sm text-muted-foreground">Enter your email and password to continue.</p>

                <div v-if="status" class="mt-4 rounded-lg bg-emerald-50 px-3 py-2 text-sm text-emerald-700">
                    {{ status }}
                </div>

                <form class="mt-6 space-y-4" @submit.prevent="submit">
                    <div class="space-y-2">
                        <Label for="email">Email</Label>
                        <Input
                            id="email"
                            v-model="form.email"
                            type="email"
                            placeholder="name@example.com"
                            required
                            autofocus
                            autocomplete="username"
                        />
                        <p v-if="form.errors.email" class="text-sm text-rose-600">{{ form.errors.email }}</p>
                    </div>

                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <Label for="password">Password</Label>
                            <Link
                                v-if="canResetPassword"
                                href="/forgot-password"
                                class="text-xs text-blue-600 hover:text-blue-700"
                            >
                                Forgot password?
                            </Link>
                        </div>
                        <Input
                            id="password"
                            v-model="form.password"
                            type="password"
                            required
                            autocomplete="current-password"
                        />
                        <p v-if="form.errors.password" class="text-sm text-rose-600">{{ form.errors.password }}</p>
                    </div>

                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <Checkbox
                            :checked="form.remember"
                            @update:checked="form.remember = $event"
                        />
                        Remember me
                    </label>

                    <Button type="submit" class="w-full" :disabled="form.processing">
                        {{ form.processing ? 'Signing in...' : 'Sign in' }}
                    </Button>
                </form>
            </div>
        </div>
    </div>
</template>
