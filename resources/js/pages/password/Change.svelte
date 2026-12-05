<script module lang="ts">
    export const layout = {
        title: 'Set a new password',
        description: 'Choose a new password before continuing to the dashboard',
    };
</script>

<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import ChangePasswordController from '@/actions/App/Http/Controllers/Auth/ChangePasswordController';
    import AppHead from '@/components/AppHead.svelte';
    import InputError from '@/components/InputError.svelte';
    import PasswordInput from '@/components/PasswordInput.svelte';
    import { Button } from '@/components/ui/button';
    import { Label } from '@/components/ui/label';
    import { Spinner } from '@/components/ui/spinner';

    let {
        forced = false,
    }: {
        forced?: boolean;
    } = $props();
</script>

<AppHead title="Change password" />

{#if forced}
    <div
        class="mb-6 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-200"
    >
        Your account was created by an administrator. For security, you must
        set a new password before using the application.
    </div>
{/if}

<Form
    {...ChangePasswordController.update.form()}
    class="flex flex-col gap-6"
    resetOnSuccess={['current_password', 'password', 'password_confirmation']}
>
    {#snippet children({ errors, processing })}
        <div class="grid gap-2">
            <Label for="current_password">Current password</Label>
            <PasswordInput
                id="current_password"
                name="current_password"
                required
                autocomplete="current-password"
                placeholder="Current password"
            />
            <InputError message={errors.current_password} />
        </div>

        <div class="grid gap-2">
            <Label for="password">New password</Label>
            <PasswordInput
                id="password"
                name="password"
                required
                autocomplete="new-password"
                placeholder="New password"
            />
            <InputError message={errors.password} />
        </div>

        <div class="grid gap-2">
            <Label for="password_confirmation">Confirm password</Label>
            <PasswordInput
                id="password_confirmation"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Confirm password"
            />
            <InputError message={errors.password_confirmation} />
        </div>

        <Button type="submit" disabled={processing} class="w-full">
            {#if processing}
                <Spinner />
            {/if}
            Update password
        </Button>
    {/snippet}
</Form>
