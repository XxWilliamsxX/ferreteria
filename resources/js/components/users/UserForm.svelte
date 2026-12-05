<script lang="ts">
    import { Link, useForm } from '@inertiajs/svelte';
    import { untrack } from 'svelte';
    import InputError from '@/components/InputError.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import { Spinner } from '@/components/ui/spinner';
    import { index } from '@/routes/users';
    import type { Role, User } from '@/types';

    let {
        action,
        method = 'post',
        user = null,
        roles,
        submitLabel = 'Save',
    }: {
        action: string;
        method?: 'post' | 'put' | 'patch';
        user?: User | null;
        roles: Role[];
        submitLabel?: string;
    } = $props();

    type FieldName =
        | 'username'
        | 'email'
        | 'role_id'
        | 'password'
        | 'password_confirmation';

    const isEdit = $derived(user !== null);

    const initial = untrack(() => ({
        username: user?.username ?? '',
        email: user?.email ?? '',
        role_id: user?.role?.id?.toString() ?? '',
        must_change_password: user?.must_change_password ?? true,
    }));

    const form = useForm<{
        username: string;
        email: string;
        role_id: string;
        password: string;
        password_confirmation: string;
        must_change_password: boolean;
    }>(
        untrack(() => ({
            ...initial,
            password: '',
            password_confirmation: '',
        })),
    );

    let touched = $state<Record<FieldName, boolean>>({
        username: false,
        email: false,
        role_id: false,
        password: false,
        password_confirmation: false,
    });

    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    /**
     * Validate the form values on the client so users get feedback while typing.
     *
     * @returns A map of field names to validation messages.
     */
    function collectErrors(): Partial<Record<FieldName, string>> {
        const errors: Partial<Record<FieldName, string>> = {};

        const username = form.username.trim();

        if (!username) {
            errors.username = 'Username is required.';
        } else if (username.length > 25) {
            errors.username = 'Username must not be greater than 25 characters.';
        }

        const email = form.email.trim();

        if (!email) {
            errors.email = 'Email is required.';
        } else if (!emailPattern.test(email)) {
            errors.email = 'Enter a valid email address.';
        }

        if (!form.role_id) {
            errors.role_id = 'Select a role.';
        }

        if (!isEdit) {
            if (!form.password) {
                errors.password = 'Password is required.';
            } else if (form.password.length < 8) {
                errors.password = 'Password must be at least 8 characters.';
            }

            if (!form.password_confirmation) {
                errors.password_confirmation = 'Confirm the password.';
            }
        }

        if (
            form.password_confirmation &&
            form.password !== form.password_confirmation
        ) {
            errors.password_confirmation = 'Passwords do not match.';
        }

        return errors;
    }

    const clientErrors = $derived.by(collectErrors);

    const visibleErrors = $derived.by(() => {
        const errors: Partial<Record<FieldName, string>> = {};

        for (const field of Object.keys(touched) as FieldName[]) {
            const message = clientErrors[field];

            if (touched[field] && message) {
                errors[field] = message;
            }
        }

        return { ...errors, ...form.errors };
    });

    const hasClientErrors = $derived(Object.keys(clientErrors).length > 0);

    function markTouched(field: FieldName) {
        touched[field] = true;
        form.clearErrors(field);
    }

    function submit(event: SubmitEvent) {
        event.preventDefault();

        touched = {
            username: true,
            email: true,
            role_id: true,
            password: true,
            password_confirmation: true,
        };

        if (hasClientErrors) {
            return;
        }

        form.transform((data) => {
            if (!isEdit) {
                return data;
            }

            const payload: Record<string, string | boolean> = {};

            if (data.username !== initial.username) {
                payload.username = data.username;
            }

            if (data.email !== initial.email) {
                payload.email = data.email;
            }

            if (data.role_id !== initial.role_id) {
                payload.role_id = data.role_id;
            }

            if (
                data.must_change_password !== initial.must_change_password
            ) {
                payload.must_change_password = data.must_change_password;
            }

            if (data.password) {
                payload.password = data.password;
                payload.password_confirmation = data.password_confirmation;
                payload.must_change_password = data.must_change_password;
            }

            return payload;
        });

        form.submit(method, action, { preserveScroll: true });
    }
</script>

<form onsubmit={submit} class="space-y-6" novalidate>
    <div class="grid gap-6 md:grid-cols-2">
        <div class="grid gap-2">
            <Label for="username">Username</Label>
            <Input
                id="username"
                name="username"
                bind:value={form.username}
                oninput={() => markTouched('username')}
                autocomplete="username"
                placeholder="Display name"
                aria-invalid={visibleErrors.username ? 'true' : 'false'}
            />
            <InputError message={visibleErrors.username} />
        </div>

        <div class="grid gap-2">
            <Label for="email">Email address</Label>
            <Input
                id="email"
                type="email"
                name="email"
                bind:value={form.email}
                oninput={() => markTouched('email')}
                autocomplete="email"
                placeholder="email@example.com"
                aria-invalid={visibleErrors.email ? 'true' : 'false'}
            />
            <InputError message={visibleErrors.email} />
        </div>

        <div class="grid gap-2">
            <Label for="role_id">Role</Label>
            <select
                id="role_id"
                name="role_id"
                bind:value={form.role_id}
                onchange={() => markTouched('role_id')}
                class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                aria-invalid={visibleErrors.role_id ? 'true' : 'false'}
            >
                <option value="" disabled>Select a role</option>
                {#each roles as role (role.id)}
                    <option value={role.id.toString()}>
                        {role.name.charAt(0).toUpperCase() + role.name.slice(1)}
                    </option>
                {/each}
            </select>
            <InputError message={visibleErrors.role_id} />
        </div>

        <div class="grid gap-2">
            <Label for="password">
                Password
                {#if isEdit}
                    <span class="text-xs font-normal text-muted-foreground">
                        (leave blank to keep the current password)
                    </span>
                {/if}
            </Label>
            <Input
                id="password"
                type="password"
                name="password"
                bind:value={form.password}
                oninput={() => markTouched('password')}
                autocomplete="new-password"
                placeholder="Password"
                aria-invalid={visibleErrors.password ? 'true' : 'false'}
            />
            <InputError message={visibleErrors.password} />
        </div>

        <div class="grid gap-2">
            <Label for="password_confirmation">Confirm password</Label>
            <Input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                bind:value={form.password_confirmation}
                oninput={() => markTouched('password_confirmation')}
                autocomplete="new-password"
                placeholder="Confirm password"
                aria-invalid={visibleErrors.password_confirmation
                    ? 'true'
                    : 'false'}
            />
            <InputError message={visibleErrors.password_confirmation} />
        </div>
    </div>

    <div class="flex items-start gap-3 rounded-lg border border-input p-4">
        <input
            id="must_change_password"
            type="checkbox"
            name="must_change_password"
            bind:checked={form.must_change_password}
            class="mt-0.5 size-4 rounded border-input accent-primary"
        />
        <div class="grid gap-1">
            <Label for="must_change_password" class="cursor-pointer">
                Require a password change at next login
            </Label>
            <p class="text-sm text-muted-foreground">
                The user will be asked to set a new password right after signing
                in.
            </p>
        </div>
    </div>

    <InputError message={visibleErrors.password_confirmation} />

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center">
        <Button type="submit" disabled={form.processing}>
            {#if form.processing}
                <Spinner />
            {/if}
            {submitLabel}
        </Button>
        <Button variant="ghost" asChild>
            {#snippet children(props)}
                <Link {...props} href={index()}>Cancel</Link>
            {/snippet}
        </Button>
    </div>
</form>
