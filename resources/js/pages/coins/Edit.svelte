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
            {
                title: 'Editar moneda',
                href: index(),
            },
        ],
    };
</script>

<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import CoinForm from '@/components/coins/CoinForm.svelte';
    import CoinController from '@/actions/App/Http/Controllers/CoinController';
    import type { Coin } from '@/types';

    let {
        coin,
    }: {
        coin: Coin;
    } = $props();
</script>

<AppHead title="Editar moneda" />

<div class="mx-auto flex w-full max-w-3xl flex-col gap-6 p-4 md:p-6">
    <div>
        <h1 class="text-xl font-semibold tracking-tight">Editar moneda</h1>
        <p class="text-sm text-muted-foreground">
            Actualiza los datos de {coin.name}. Usa la lista de monedas para
            activarla o desactivarla.
        </p>
    </div>

    <CoinForm
        action={CoinController.update.url(coin.id)}
        method="patch"
        {coin}
        submitLabel="Guardar cambios"
    />
</div>
