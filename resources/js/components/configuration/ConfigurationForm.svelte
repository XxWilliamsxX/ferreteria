<script lang="ts">
    import { Link, useForm } from '@inertiajs/svelte';
    import { untrack } from 'svelte';
    import InputError from '@/components/InputError.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import { Spinner } from '@/components/ui/spinner';
    import { edit } from '@/routes/configuration';
    import type { Configuration } from '@/types';

    let {
        action,
        configuration,
        submitLabel = 'Guardar cambios',
    }: {
        action: string;
        configuration: Configuration;
        submitLabel?: string;
    } = $props();

    type FieldName =
        | 'name_store'
        | 'color_primary'
        | 'color_secondary'
        | 'color_primary_dark'
        | 'color_secondary_dark'
        | 'logo';

    type ColorFieldName =
        | 'color_primary'
        | 'color_secondary'
        | 'color_primary_dark'
        | 'color_secondary_dark';

    type FormData = {
        name_store: string;
        color_primary: string;
        color_secondary: string;
        color_primary_dark: string;
        color_secondary_dark: string;
        logo: File | null;
    };

    const initial = untrack(() => ({
        name_store: configuration.name_store,
        color_primary: configuration.color_primary,
        color_secondary: configuration.color_secondary,
        color_primary_dark: configuration.color_primary_dark,
        color_secondary_dark: configuration.color_secondary_dark,
    }));

    const form = useForm<FormData>(
        untrack(() => ({
            ...initial,
            logo: null,
        })),
    );

    let touched = $state<Record<FieldName, boolean>>({
        name_store: false,
        color_primary: false,
        color_secondary: false,
        color_primary_dark: false,
        color_secondary_dark: false,
        logo: false,
    });

    let logoPreview = $state<string | null>(
        untrack(() => configuration.logo_url),
    );
    let logoInput = $state<HTMLInputElement | null>(null);

    const hexPattern = /^#[0-9a-fA-F]{6}$/;
    const allowedLogoTypes = ['image/png', 'image/jpeg', 'image/webp'];
    const maxLogoSize = 2 * 1024 * 1024;

    const colorFields: { name: ColorFieldName; label: string }[] = [
        { name: 'color_primary', label: 'Color primario' },
        { name: 'color_secondary', label: 'Color secundario' },
        { name: 'color_primary_dark', label: 'Color primario (oscuro)' },
        { name: 'color_secondary_dark', label: 'Color secundario (oscuro)' },
    ];

    /**
     * Validate the form values on the client so users get feedback while typing.
     *
     * @returns A map of field names to validation messages.
     */
    function collectErrors(): Partial<Record<FieldName, string>> {
        const errors: Partial<Record<FieldName, string>> = {};

        const nameStore = form.name_store.trim();

        if (!nameStore) {
            errors.name_store = 'El nombre de la tienda es obligatorio.';
        } else if (nameStore.length > 50) {
            errors.name_store =
                'El nombre no debe superar los 50 caracteres.';
        }

        for (const field of colorFields) {
            const value = form[field.name].trim();

            if (!value) {
                errors[field.name] = `${field.label} es obligatorio.`;
            } else if (!hexPattern.test(value)) {
                errors[field.name] =
                    'Usa un color hexadecimal válido, por ejemplo #f97316.';
            }
        }

        if (form.logo) {
            if (!allowedLogoTypes.includes(form.logo.type)) {
                errors.logo = 'El logo debe ser una imagen PNG, JPG o WEBP.';
            } else if (form.logo.size > maxLogoSize) {
                errors.logo = 'El logo no debe superar los 2 MB.';
            }
        }

        return errors;
    }

    const clientErrors = $derived.by(collectErrors);

    const visibleErrors = $derived.by(() => {
        const errors: Partial<Record<FieldName, string>> = {};

        for (const field of Object.keys(touched) as FieldName[]) {
            const message = clientErrors[field];

            if (touched[field] && message) {
                errors[field] = message;
            }
        }

        return { ...errors, ...form.errors };
    });

    const hasClientErrors = $derived(Object.keys(clientErrors).length > 0);

    function markTouched(field: FieldName) {
        touched[field] = true;
        form.clearErrors(field);
    }

    function handleLogoChange(event: Event) {
        const input = event.currentTarget as HTMLInputElement;
        const file = input.files?.[0] ?? null;

        if (logoPreview?.startsWith('blob:')) {
            URL.revokeObjectURL(logoPreview);
        }

        form.logo = file;
        logoPreview = file ? URL.createObjectURL(file) : configuration.logo_url;
        markTouched('logo');
    }

    function clearLogoSelection() {
        if (logoPreview?.startsWith('blob:')) {
            URL.revokeObjectURL(logoPreview);
        }

        form.logo = null;
        logoPreview = configuration.logo_url;

        if (logoInput) {
            logoInput.value = '';
        }
    }

    function submit(event: SubmitEvent) {
        event.preventDefault();

        touched = {
            name_store: true,
            color_primary: true,
            color_secondary: true,
            color_primary_dark: true,
            color_secondary_dark: true,
            logo: true,
        };

        if (hasClientErrors) {
            return;
        }

        form.submit('patch', action, { preserveScroll: true });
    }
</script>

<form onsubmit={submit} class="space-y-6" novalidate>
    <div
        class="grid gap-4 rounded-xl border p-4 sm:grid-cols-[auto_1fr] sm:items-center"
    >
        <div
            class="flex size-24 items-center justify-center overflow-hidden rounded-lg border bg-muted"
        >
            {#if logoPreview}
                <img
                    src={logoPreview}
                    alt="Logo de la tienda"
                    class="size-full object-contain"
                />
            {:else}
                <span class="text-xs text-muted-foreground">Sin logo</span>
            {/if}
        </div>

        <div class="grid gap-2">
            <Label for="logo">Logo de la tienda</Label>
            <input
                id="logo"
                type="file"
                accept="image/png,image/jpeg,image/webp"
                onchange={handleLogoChange}
                bind:this={logoInput}
                class="flex h-9 w-full cursor-pointer rounded-md border border-input bg-background px-3 py-1 text-sm shadow-sm transition-colors file:border-0 file:bg-transparent file:text-sm file:font-medium focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
            />
            <p class="text-xs text-muted-foreground">
                PNG, JPG o WEBP. Tamaño máximo 2 MB.
            </p>
            <InputError message={visibleErrors.logo} />
            {#if form.logo}
                <Button
                    type="button"
                    variant="ghost"
                    size="sm"
                    class="w-fit"
                    onclick={clearLogoSelection}
                >
                    Quitar selección
                </Button>
            {/if}
        </div>
    </div>

    <div class="grid gap-2">
        <Label for="name_store">Nombre de la tienda</Label>
        <Input
            id="name_store"
            name="name_store"
            bind:value={form.name_store}
            oninput={() => markTouched('name_store')}
            placeholder="Ferretería El Tornillo Feliz"
            aria-invalid={visibleErrors.name_store ? 'true' : 'false'}
        />
        <InputError message={visibleErrors.name_store} />
    </div>

    <div class="grid gap-6 sm:grid-cols-2">
        {#each colorFields as field (field.name)}
            <div class="grid gap-2">
                <Label for={field.name}>{field.label}</Label>
                <div class="flex items-center gap-2">
                    <input
                        id={`${field.name}_picker`}
                        type="color"
                        bind:value={form[field.name]}
                        oninput={() => markTouched(field.name)}
                        class="h-9 w-12 cursor-pointer rounded-md border border-input bg-background p-1"
                        aria-label={`${field.label} selector`}
                    />
                    <Input
                        id={field.name}
                        name={field.name}
                        bind:value={form[field.name]}
                        oninput={() => markTouched(field.name)}
                        placeholder="#f97316"
                        maxlength={7}
                        class="font-mono uppercase"
                        aria-invalid={visibleErrors[field.name]
                            ? 'true'
                            : 'false'}
                    />
                </div>
                <InputError message={visibleErrors[field.name]} />
            </div>
        {/each}
    </div>

    <div class="rounded-xl border p-4">
        <p class="text-sm font-medium">Vista previa</p>
        <div class="mt-3 flex flex-wrap items-center gap-3">
            <div
                class="flex size-12 items-center justify-center rounded-lg text-sm font-semibold text-white"
                style={`background-color: ${form.color_primary}`}
            >
                A
            </div>
            <div
                class="flex size-12 items-center justify-center rounded-lg text-sm font-semibold text-white"
                style={`background-color: ${form.color_secondary}`}
            >
                B
            </div>
            <div
                class="flex size-12 items-center justify-center rounded-lg text-sm font-semibold text-white"
                style={`background-color: ${form.color_primary_dark}`}
            >
                A
            </div>
            <div
                class="flex size-12 items-center justify-center rounded-lg text-sm font-semibold text-white"
                style={`background-color: ${form.color_secondary_dark}`}
            >
                B
            </div>
            <span class="text-sm text-muted-foreground">
                {form.name_store || 'Nombre de la tienda'}
            </span>
        </div>
    </div>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center">
        <Button type="submit" disabled={form.processing}>
            {#if form.processing}
                <Spinner />
            {/if}
            {submitLabel}
        </Button>
        <Button variant="ghost" asChild>
            {#snippet children(props)}
                <Link {...props} href={edit()}>Restablecer</Link>
            {/snippet}
        </Button>
    </div>
</form>
