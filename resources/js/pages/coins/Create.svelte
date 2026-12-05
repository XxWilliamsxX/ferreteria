<script module lang="ts">
    import { dashboard } from '@/routes';
    import { create, index } from '@/routes/coins';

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
            {
                title: 'Nueva moneda',
                href: create(),
            },
        ],
    };
</script>

<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import CoinForm from '@/components/coins/CoinForm.svelte';
    import CoinController from '@/actions/App/Http/Controllers/CoinController';
</script>

<AppHead title="Nueva moneda" />

<div class="mx-auto flex w-full max-w-3xl flex-col gap-6 p-4 md:p-6">
    <div>
        <h1 class="text-xl font-semibold tracking-tight">Nueva moneda</h1>
        <p class="text-sm text-muted-foreground">
            Registra una moneda con su nombre, código y símbolo.
        </p>
    </div>

    <CoinForm
        action={CoinController.store.url()}
        method="post"
        submitLabel="Crear moneda"
    />
</div>
