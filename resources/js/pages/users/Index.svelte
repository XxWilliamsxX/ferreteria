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
        ],
    };
</script>

<script lang="ts">
    import { Link, router } from '@inertiajs/svelte';
    import { untrack } from 'svelte';
    import Pencil from '@lucide/svelte/icons/pencil';
    import Plus from '@lucide/svelte/icons/plus';
    import Power from '@lucide/svelte/icons/power';
    import Search from '@lucide/svelte/icons/search';
    import AppHead from '@/components/AppHead.svelte';
    import Pagination from '@/components/Pagination.svelte';
    import DeleteUserDialog from '@/components/users/DeleteUserDialog.svelte';
    import { Badge } from '@/components/ui/badge';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import {
        create,
        edit,
        index as usersIndex,
        status as userStatus,
    } from '@/routes/users';
    import type { Paginated, Role, User } from '@/types';

    let {
        users,
        filters = {},
        roles,
    }: {
        users: Paginated<User>;
        filters?: {
            search?: string;
            role_id?: string | number | null;
            status?: string | null;
        };
        roles: Role[];
    } = $props();

    let search = $state(untrack(() => filters.search ?? ''));
    let roleId = $state(untrack(() => filters.role_id?.toString() ?? ''));
    let status = $state(untrack(() => filters.status ?? ''));

    const hasFilters = $derived(
        search !== '' || roleId !== '' || status !== '',
    );

    function applyFilters(event: SubmitEvent) {
        event.preventDefault();

        router.get(
            usersIndex().url,
            {
                search: search || undefined,
                role_id: roleId || undefined,
                status: status || undefined,
            },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            },
        );
    }

    function clearFilters() {
        search = '';
        roleId = '';
        status = '';

        router.get(
            usersIndex().url,
            {},
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            },
        );
    }

    function formatDate(value: string): string {
        return new Date(value).toLocaleDateString(undefined, {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
        });
    }

    function capitalize(value: string): string {
        return value.charAt(0).toUpperCase() + value.slice(1);
    }

    let togglingUserId = $state<number | null>(null);

    function toggleStatus(user: User) {
        togglingUserId = user.id;

        router.patch(
            userStatus.url(user.id),
            {
                status: user.status === 'active' ? 'inactive' : 'active',
            },
            {
                preserveScroll: true,
                preserveState: true,
                onFinish: () => {
                    togglingUserId = null;
                },
            },
        );
    }
</script>

<AppHead title="Users" />

<div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto rounded-xl p-4 md:p-6">
    <div
        class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
    >
        <div>
            <h1 class="text-xl font-semibold tracking-tight">Users</h1>
            <p class="text-sm text-muted-foreground">
                Manage the users that can access the application.
            </p>
        </div>

        <Button asChild>
            {#snippet children(props)}
                <Link {...props} href={create()}>
                    <Plus class="size-4" />
                    New user
                </Link>
            {/snippet}
        </Button>
    </div>

    <form
        onsubmit={applyFilters}
        class="grid gap-3 rounded-xl border p-4 sm:grid-cols-2 lg:grid-cols-4"
    >
        <div class="grid gap-2 sm:col-span-2">
            <Label for="search" class="sr-only">Search</Label>
            <div class="relative">
                <Search
                    class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                />
                <Input
                    id="search"
                    bind:value={search}
                    placeholder="Search by username or email"
                    class="pl-9"
                />
            </div>
        </div>

        <div class="grid gap-2">
            <Label for="role_id" class="sr-only">Role</Label>
            <select
                id="role_id"
                bind:value={roleId}
                class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
            >
                <option value="">All roles</option>
                {#each roles as role (role.id)}
                    <option value={role.id.toString()}>
                        {capitalize(role.name)}
                    </option>
                {/each}
            </select>
        </div>

        <div class="grid gap-2">
            <Label for="status" class="sr-only">Status</Label>
            <select
                id="status"
                bind:value={status}
                class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
            >
                <option value="">All statuses</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>

        <div class="flex items-center gap-2 sm:col-span-2 lg:col-span-4">
            <Button type="submit" size="sm">Apply filters</Button>
            {#if hasFilters}
                <Button
                    type="button"
                    variant="ghost"
                    size="sm"
                    onclick={clearFilters}
                >
                    Clear
                </Button>
            {/if}
        </div>
    </form>

    {#if users.data.length === 0}
        <div
            class="flex flex-col items-center justify-center gap-2 rounded-xl border border-dashed p-12 text-center"
        >
            <p class="font-medium">No users found</p>
            <p class="text-sm text-muted-foreground">
                Try adjusting the filters or create a new user.
            </p>
        </div>
    {:else}
        <div class="hidden overflow-x-auto rounded-xl border md:block">
            <table class="w-full min-w-[720px] text-sm">
                <thead class="border-b bg-muted/50 text-left">
                    <tr>
                        <th class="px-4 py-3 font-medium">User</th>
                        <th class="px-4 py-3 font-medium">Role</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium">Created</th>
                        <th class="px-4 py-3 text-right font-medium">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody>
                    {#each users.data as user (user.id)}
                        <tr class="border-b last:border-0">
                            <td class="px-4 py-3">
                                <div class="flex flex-col">
                                    <span class="font-medium">
                                        {user.username}
                                    </span>
                                    <span class="text-xs text-muted-foreground">
                                        {user.email}
                                    </span>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                {#if user.role}
                                    <Badge
                                        variant={user.role.name === 'admin'
                                            ? 'default'
                                            : 'secondary'}
                                    >
                                        {capitalize(user.role.name)}
                                    </Badge>
                                {/if}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap items-center gap-2">
                                    <Badge
                                        variant={user.status === 'active'
                                            ? 'outline'
                                            : 'destructive'}
                                    >
                                        {capitalize(user.status)}
                                    </Badge>
                                    {#if user.must_change_password}
                                        <Badge variant="secondary">
                                            Password pending
                                        </Badge>
                                    {/if}
                                    <Button
                                        type="button"
                                        variant="outline"
                                        size="sm"
                                        class="h-7 gap-1 px-2 text-xs"
                                        disabled={togglingUserId === user.id ||
                                            user.can_toggle_status === false}
                                        title={user.can_toggle_status === false
                                            ? 'The last active administrator cannot be deactivated.'
                                            : undefined}
                                        onclick={() => toggleStatus(user)}
                                    >
                                        <Power class="size-3.5" />
                                        {user.status === 'active'
                                            ? 'Deactivate'
                                            : 'Activate'}
                                    </Button>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-muted-foreground">
                                {formatDate(user.created_at)}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    <Button
                                        variant="ghost"
                                        size="icon"
                                        asChild
                                    >
                                        {#snippet children(props)}
                                            <Link
                                                {...props}
                                                href={edit(user.id)}
                                                aria-label="Edit user"
                                            >
                                                <Pencil class="size-4" />
                                            </Link>
                                        {/snippet}
                                    </Button>
                                    <DeleteUserDialog {user} />
                                </div>
                            </td>
                        </tr>
                    {/each}
                </tbody>
            </table>
        </div>

        <div class="space-y-3 md:hidden">
            {#each users.data as user (user.id)}
                <div class="space-y-4 rounded-xl border p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="truncate font-medium">{user.username}</p>
                            <p class="truncate text-xs text-muted-foreground">
                                {user.email}
                            </p>
                        </div>
                        <div class="flex items-center gap-1">
                            <Button variant="ghost" size="icon" asChild>
                                {#snippet children(props)}
                                    <Link
                                        {...props}
                                        href={edit(user.id)}
                                        aria-label="Edit user"
                                    >
                                        <Pencil class="size-4" />
                                    </Link>
                                {/snippet}
                            </Button>
                            <DeleteUserDialog {user} />
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        {#if user.role}
                            <Badge
                                variant={user.role.name === 'admin'
                                    ? 'default'
                                    : 'secondary'}
                            >
                                {capitalize(user.role.name)}
                            </Badge>
                        {/if}
                        <Badge
                            variant={user.status === 'active'
                                ? 'outline'
                                : 'destructive'}
                        >
                            {capitalize(user.status)}
                        </Badge>
                        {#if user.must_change_password}
                            <Badge variant="secondary">Password pending</Badge>
                        {/if}
                        <Button
                            type="button"
                            variant="outline"
                            size="sm"
                            class="h-7 gap-1 px-2 text-xs"
                            disabled={togglingUserId === user.id ||
                                user.can_toggle_status === false}
                            title={user.can_toggle_status === false
                                ? 'The last active administrator cannot be deactivated.'
                                : undefined}
                            onclick={() => toggleStatus(user)}
                        >
                            <Power class="size-3.5" />
                            {user.status === 'active'
                                ? 'Deactivate'
                                : 'Activate'}
                        </Button>
                    </div>

                    <p class="text-xs text-muted-foreground">
                        Created {formatDate(user.created_at)}
                    </p>
                </div>
            {/each}
        </div>

        <Pagination paginator={users} />
    {/if}
</div>
