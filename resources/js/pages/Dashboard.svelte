<script module lang="ts">
    import { dashboard } from '@/routes';

    export const layout = {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    };
</script>

<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import FolderTree from '@lucide/svelte/icons/folder-tree';
    import Package from '@lucide/svelte/icons/package';
    import TriangleAlert from '@lucide/svelte/icons/triangle-alert';
    import UserCheck from '@lucide/svelte/icons/user-check';
    import Users from '@lucide/svelte/icons/users';
    import AppHead from '@/components/AppHead.svelte';
    import { Button } from '@/components/ui/button';
    import {
        Card,
        CardContent,
        CardHeader,
        CardTitle,
    } from '@/components/ui/card';
    import { index as usersIndex } from '@/routes/users';
    import type { User } from '@/types';

    let {
        stats,
    }: {
        stats: {
            users: number;
            active_users: number;
            products: number;
            categories: number;
            low_stock: number;
        };
    } = $props();

    const user = $derived<User | null>(page.props.auth.user);
    const isAdmin = $derived(user?.role?.name === 'admin');

    const cards = $derived([
        {
            title: 'Users',
            value: stats.users,
            icon: Users,
            description: 'Total accounts',
        },
        {
            title: 'Active users',
            value: stats.active_users,
            icon: UserCheck,
            description: 'Enabled accounts',
        },
        {
            title: 'Products',
            value: stats.products,
            icon: Package,
            description: 'In the catalog',
        },
        {
            title: 'Categories',
            value: stats.categories,
            icon: FolderTree,
            description: 'Product groups',
        },
        {
            title: 'Low stock',
            value: stats.low_stock,
            icon: TriangleAlert,
            description: 'At or below minimum',
        },
    ]);
</script>

<AppHead title="Dashboard" />

<div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto rounded-xl p-4 md:p-6">
    <div
        class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
    >
        <div>
            <h1 class="text-xl font-semibold tracking-tight">
                Welcome back{user ? `, ${user.username}` : ''}
            </h1>
            <p class="text-sm text-muted-foreground">
                Here is a quick overview of your store.
            </p>
        </div>

        {#if isAdmin}
            <Button asChild>
                {#snippet children(props)}
                    <Link {...props} href={usersIndex()}>
                        <Users class="size-4" />
                        Manage users
                    </Link>
                {/snippet}
            </Button>
        {/if}
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
        {#each cards as card (card.title)}
            <Card>
                <CardHeader
                    class="flex flex-row items-center justify-between gap-2 space-y-0 pb-2"
                >
                    <CardTitle class="text-sm font-medium text-muted-foreground">
                        {card.title}
                    </CardTitle>
                    <card.icon class="size-4 text-muted-foreground" />
                </CardHeader>
                <CardContent>
                    <p class="text-2xl font-semibold">{card.value}</p>
                    <p class="text-xs text-muted-foreground">
                        {card.description}
                    </p>
                </CardContent>
            </Card>
        {/each}
    </div>

    {#if stats.low_stock > 0}
        <div
            class="flex flex-col gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4 text-amber-900 sm:flex-row sm:items-center sm:justify-between dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-200"
        >
            <div class="flex items-start gap-3">
                <TriangleAlert class="mt-0.5 size-5 shrink-0" />
                <div>
                    <p class="font-medium">Inventory needs attention</p>
                    <p class="text-sm">
                        {stats.low_stock} product(s) are at or below their
                        minimum stock level.
                    </p>
                </div>
            </div>
        </div>
    {/if}
</div>
