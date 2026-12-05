<script module lang="ts">
    import { dashboard } from '@/routes';
    import { index } from '@/routes/users';

    export const layout = {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
            {
                title: 'Users',
                href: index(),
            },
            {
                title: 'Edit user',
                href: index(),
            },
        ],
    };
</script>

<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import UserForm from '@/components/users/UserForm.svelte';
    import UserController from '@/actions/App/Http/Controllers/UserController';
    import type { Role, User } from '@/types';

    let {
        user,
        roles,
    }: {
        user: User;
        roles: Role[];
    } = $props();
</script>

<AppHead title="Edit user" />

<div class="mx-auto flex w-full max-w-3xl flex-col gap-6 p-4 md:p-6">
    <div>
        <h1 class="text-xl font-semibold tracking-tight">Edit user</h1>
        <p class="text-sm text-muted-foreground">
            Update {user.username}'s account details and role. Use the users
            list to activate or deactivate the account.
        </p>
    </div>

    <UserForm
        action={UserController.update.url(user.id)}
        method="patch"
        {user}
        {roles}
        submitLabel="Save changes"
    />
</div>
