<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import AppLogoMark from '@/components/AppLogoMark.svelte';
    import { Button } from '@/components/ui/button';
    import { toUrl } from '@/lib/utils';
    import { dashboard, login } from '@/routes';

    const auth = $derived(page.props.auth);
    const name = $derived(page.props.name || 'Ferretería');
    const year = new Date().getFullYear();
</script>

<AppHead title="Home" />

<div class="relative flex min-h-svh flex-col bg-background">
    <div
        aria-hidden="true"
        class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-[480px] bg-[radial-gradient(ellipse_at_top,var(--primary)_0%,transparent_65%)] opacity-20"
    ></div>

    <header
        class="mx-auto flex w-full max-w-6xl items-center justify-between gap-4 px-6 py-6"
    >
        <div class="flex min-w-0 items-center gap-3">
            <div
                class="flex size-10 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-primary text-primary-foreground"
            >
                <AppLogoMark class="size-7" />
            </div>
            <span class="truncate text-sm font-semibold sm:text-base">
                {name}
            </span>
        </div>

        <nav class="shrink-0">
            {#if auth.user}
                <Button asChild size="sm">
                    {#snippet children(props)}
                        <Link {...props} href={toUrl(dashboard())}>
                            Dashboard
                        </Link>
                    {/snippet}
                </Button>
            {:else}
                <Button asChild size="sm">
                    {#snippet children(props)}
                        <Link {...props} href={toUrl(login())}>
                            Sign in
                        </Link>
                    {/snippet}
                </Button>
            {/if}
        </nav>
    </header>

    <main
        class="mx-auto flex w-full max-w-3xl flex-1 flex-col items-center justify-center px-6 py-16 text-center"
    >
        <div
            class="mb-8 flex size-28 items-center justify-center overflow-hidden rounded-2xl border bg-card p-5 shadow-sm"
        >
            <AppLogoMark class="size-full" />
        </div>

        <h1 class="text-3xl font-bold tracking-tight text-balance sm:text-5xl">
            {name}
        </h1>
        <p class="mt-4 max-w-xl text-balance text-muted-foreground sm:text-lg">
            Manage your inventory, sales, users and store settings from a
            single place.
        </p>

        <div class="mt-10 flex flex-col gap-3 sm:flex-row">
            {#if auth.user}
                <Button asChild size="lg">
                    {#snippet children(props)}
                        <Link {...props} href={toUrl(dashboard())}>
                            Go to dashboard
                        </Link>
                    {/snippet}
                </Button>
            {:else}
                <Button asChild size="lg">
                    {#snippet children(props)}
                        <Link {...props} href={toUrl(login())}>
                            Sign in
                        </Link>
                    {/snippet}
                </Button>
            {/if}
        </div>
    </main>

    <footer
        class="mx-auto w-full max-w-6xl px-6 py-6 text-center text-xs text-muted-foreground"
    >
        © {year} {name}
    </footer>
</div>
