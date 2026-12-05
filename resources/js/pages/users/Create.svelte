<script module lang="ts">
    import { dashboard } from '@/routes';
    import { create, index } from '@/routes/users';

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
                title: 'Create user',
                href: create(),
            },
        ],
    };
</script>

<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import UserForm from '@/components/users/UserForm.svelte';
    import UserController from '@/actions/App/Http/Controllers/UserController';
    import type { Role } from '@/types';

    let {
        roles,
    }: {
        roles: Role[];
    } = $props();
</script>

<AppHead title="Create user" />

<div class="mx-auto flex w-full max-w-3xl flex-col gap-6 p-4 md:p-6">
    <div>
        <h1 class="text-xl font-semibold tracking-tight">Create user</h1>
        <p class="text-sm text-muted-foreground">
            Add a new user and choose the role that defines their access.
        </p>
    </div>

    <UserForm
        action={UserController.store.url()}
        method="post"
        {roles}
        submitLabel="Create user"
    />
</div>
