<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import type { Paginated } from '@/types';
    import { cn } from '@/lib/utils';

    let {
        paginator,
        class: className = '',
    }: {
        paginator: Paginated<unknown>;
        class?: string;
    } = $props();
</script>

{#if paginator.total > 0}
    <div
        class={cn(
            'flex flex-col items-center justify-between gap-4 sm:flex-row',
            className,
        )}
    >
        <p class="text-sm text-muted-foreground">
            Showing
            <span class="font-medium text-foreground">{paginator.from}</span>
            to
            <span class="font-medium text-foreground">{paginator.to}</span>
            of
            <span class="font-medium text-foreground">{paginator.total}</span>
            results
        </p>

        {#if paginator.last_page > 1}
            <nav
                class="flex flex-wrap items-center gap-1"
                aria-label="Pagination"
            >
                {#each paginator.links as link, index (index)}
                    {#if link.url}
                        <Link
                            href={link.url}
                            preserveScroll
                            class={cn(
                                'inline-flex h-8 min-w-8 items-center justify-center rounded-md border px-2 text-sm transition-colors',
                                link.active
                                    ? 'border-primary bg-primary text-primary-foreground'
                                    : 'border-input bg-background hover:bg-accent hover:text-accent-foreground',
                            )}
                        >
                            {@html link.label}
                        </Link>
                    {:else}
                        <span
                            class="inline-flex h-8 min-w-8 items-center justify-center rounded-md border border-input px-2 text-sm text-muted-foreground opacity-50"
                        >
                            {@html link.label}
                        </span>
                    {/if}
                {/each}
            </nav>
        {/if}
    </div>
{/if}
