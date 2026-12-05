<script module lang="ts">
    import { dashboard } from '@/routes';
    import { edit } from '@/routes/configuration';

    export const layout = {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
            {
                title: 'Configuración',
                href: edit(),
            },
        ],
    };
</script>

<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import ConfigurationForm from '@/components/configuration/ConfigurationForm.svelte';
    import ConfigurationController from '@/actions/App/Http/Controllers/ConfigurationController';
    import type { Configuration } from '@/types';

    let {
        configuration,
    }: {
        configuration: Configuration;
    } = $props();
</script>

<AppHead title="Configuración" />

<div class="mx-auto flex w-full max-w-3xl flex-col gap-6 p-4 md:p-6">
    <div>
        <h1 class="text-xl font-semibold tracking-tight">Configuración</h1>
        <p class="text-sm text-muted-foreground">
            Define el nombre de la tienda y los colores que se usan en el
            sistema.
        </p>
    </div>

    <ConfigurationForm
        action={ConfigurationController.update.url()}
        {configuration}
    />
</div>
