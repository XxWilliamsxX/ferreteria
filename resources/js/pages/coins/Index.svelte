<script module lang="ts">
    import { dashboard } from '@/routes';
    import { index } from '@/routes/coins';

    export const layout = {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
            {
                title: 'Monedas',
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
    import DeleteCoinDialog from '@/components/coins/DeleteCoinDialog.svelte';
    import { Badge } from '@/components/ui/badge';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import {
        create,
        edit,
        index as coinsIndex,
        status as coinStatus,
    } from '@/routes/coins';
    import type { Coin, Paginated } from '@/types';

    let {
        coins,
        filters = {},
    }: {
        coins: Paginated<Coin>;
        filters?: {
            search?: string;
            status?: string | null;
        };
    } = $props();

    let search = $state(untrack(() => filters.search ?? ''));
    let status = $state(untrack(() => filters.status ?? ''));

    const hasFilters = $derived(search !== '' || status !== '');

    function applyFilters(event: SubmitEvent) {
        event.preventDefault();

        router.get(
            coinsIndex().url,
            {
                search: search || undefined,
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
        status = '';

        router.get(
            coinsIndex().url,
            {},
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            },
        );
    }

    function capitalize(value: string): string {
        return value.charAt(0).toUpperCase() + value.slice(1);
    }

    let togglingCoinId = $state<number | null>(null);

    function toggleStatus(coin: Coin) {
        togglingCoinId = coin.id;

        router.patch(
            coinStatus.url(coin.id),
            {
                status: coin.status === 'active' ? 'inactive' : 'active',
            },
            {
                preserveScroll: true,
                preserveState: true,
                onFinish: () => {
                    togglingCoinId = null;
                },
            },
        );
    }
</script>

<AppHead title="Monedas" />

<div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto rounded-xl p-4 md:p-6">
    <div
        class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
    >
        <div>
            <h1 class="text-xl font-semibold tracking-tight">Monedas</h1>
            <p class="text-sm text-muted-foreground">
                Administra las monedas disponibles en el sistema.
            </p>
        </div>

        <Button asChild>
            {#snippet children(props)}
                <Link {...props} href={create()}>
                    <Plus class="size-4" />
                    Nueva moneda
                </Link>
            {/snippet}
        </Button>
    </div>

    <form
        onsubmit={applyFilters}
        class="grid gap-3 rounded-xl border p-4 sm:grid-cols-2 lg:grid-cols-4"
    >
        <div class="grid gap-2 sm:col-span-2">
            <Label for="search" class="sr-only">Buscar</Label>
            <div class="relative">
                <Search
                    class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                />
                <Input
                    id="search"
                    bind:value={search}
                    placeholder="Buscar por nombre o código"
                    class="pl-9"
                />
            </div>
        </div>

        <div class="grid gap-2">
            <Label for="status" class="sr-only">Estado</Label>
            <select
                id="status"
                bind:value={status}
                class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
            >
                <option value="">Todos los estados</option>
                <option value="active">Activa</option>
                <option value="inactive">Inactiva</option>
            </select>
        </div>

        <div class="flex items-center gap-2 sm:col-span-2 lg:col-span-4">
            <Button type="submit" size="sm">Aplicar filtros</Button>
            {#if hasFilters}
                <Button
                    type="button"
                    variant="ghost"
                    size="sm"
                    onclick={clearFilters}
                >
                    Limpiar
                </Button>
            {/if}
        </div>
    </form>

    {#if coins.data.length === 0}
        <div
            class="flex flex-col items-center justify-center gap-2 rounded-xl border border-dashed p-12 text-center"
        >
            <p class="font-medium">No hay monedas</p>
            <p class="text-sm text-muted-foreground">
                Ajusta los filtros o crea una nueva moneda.
            </p>
        </div>
    {:else}
        <div class="hidden overflow-x-auto rounded-xl border md:block">
            <table class="w-full min-w-[640px] text-sm">
                <thead class="border-b bg-muted/50 text-left">
                    <tr>
                        <th class="px-4 py-3 font-medium">Moneda</th>
                        <th class="px-4 py-3 font-medium">Código</th>
                        <th class="px-4 py-3 font-medium">Estado</th>
                        <th class="px-4 py-3 text-right font-medium">
                            Acciones
                        </th>
                    </tr>
                </thead>
                <tbody>
                    {#each coins.data as coin (coin.id)}
                        <tr class="border-b last:border-0">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <span class="font-medium">{coin.name}</span>
                                    <Badge variant="secondary">
                                        {coin.symbol}
                                    </Badge>
                                </div>
                            </td>
                            <td class="px-4 py-3 font-mono text-muted-foreground">
                                {coin.code}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap items-center gap-2">
                                    <Badge
                                        variant={coin.status === 'active'
                                            ? 'outline'
                                            : 'destructive'}
                                    >
                                        {coin.status === 'active'
                                            ? 'Activa'
                                            : 'Inactiva'}
                                    </Badge>
                                    <Button
                                        type="button"
                                        variant="outline"
                                        size="sm"
                                        class="h-7 gap-1 px-2 text-xs"
                                        disabled={togglingCoinId === coin.id}
                                        onclick={() => toggleStatus(coin)}
                                    >
                                        <Power class="size-3.5" />
                                        {coin.status === 'active'
                                            ? 'Desactivar'
                                            : 'Activar'}
                                    </Button>
                                </div>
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
                                                href={edit(coin.id)}
                                                aria-label="Editar moneda"
                                            >
                                                <Pencil class="size-4" />
                                            </Link>
                                        {/snippet}
                                    </Button>
                                    <DeleteCoinDialog {coin} />
                                </div>
                            </td>
                        </tr>
                    {/each}
                </tbody>
            </table>
        </div>

        <div class="space-y-3 md:hidden">
            {#each coins.data as coin (coin.id)}
                <div class="space-y-4 rounded-xl border p-4">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="truncate font-medium">{coin.name}</p>
                            <p class="text-xs text-muted-foreground">
                                {coin.code} · {coin.symbol}
                            </p>
                        </div>
                        <div class="flex items-center gap-1">
                            <Button variant="ghost" size="icon" asChild>
                                {#snippet children(props)}
                                    <Link
                                        {...props}
                                        href={edit(coin.id)}
                                        aria-label="Editar moneda"
                                    >
                                        <Pencil class="size-4" />
                                    </Link>
                                {/snippet}
                            </Button>
                            <DeleteCoinDialog {coin} />
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <Badge
                            variant={coin.status === 'active'
                                ? 'outline'
                                : 'destructive'}
                        >
                            {coin.status === 'active' ? 'Activa' : 'Inactiva'}
                        </Badge>
                        <Button
                            type="button"
                            variant="outline"
                            size="sm"
                            class="h-7 gap-1 px-2 text-xs"
                            disabled={togglingCoinId === coin.id}
                            onclick={() => toggleStatus(coin)}
                        >
                            <Power class="size-3.5" />
                            {coin.status === 'active'
                                ? 'Desactivar'
                                : 'Activar'}
                        </Button>
                    </div>
                </div>
            {/each}
        </div>

        <Pagination paginator={coins} />
    {/if}
</div>
