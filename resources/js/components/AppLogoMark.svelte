<script lang="ts">
    import { page } from '@inertiajs/svelte';
    import AppLogoIcon from '@/components/AppLogoIcon.svelte';

    let {
        class: className = '',
    }: {
        class?: string;
    } = $props();

    const logo = $derived(page.props.configuration?.logo_url ?? null);
    const name = $derived(page.props.name ?? 'Laravel');
</script>

{#if logo}
    <img src={logo} alt={name} class="object-contain {className}" />
{:else}
    <AppLogoIcon class={className} />
{/if}
