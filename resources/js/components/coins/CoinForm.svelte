<script lang="ts">
    import { Link, useForm } from '@inertiajs/svelte';
    import { untrack } from 'svelte';
    import InputError from '@/components/InputError.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import { Spinner } from '@/components/ui/spinner';
    import { index } from '@/routes/coins';
    import type { Coin } from '@/types';

    let {
        action,
        method = 'post',
        coin = null,
        submitLabel = 'Guardar',
    }: {
        action: string;
        method?: 'post' | 'put' | 'patch';
        coin?: Coin | null;
        submitLabel?: string;
    } = $props();

    type FieldName = 'name' | 'code' | 'symbol';

    const isEdit = $derived(coin !== null);

    const initial = untrack(() => ({
        name: coin?.name ?? '',
        code: coin?.code ?? '',
        symbol: coin?.symbol ?? '',
    }));

    const form = useForm<{
        name: string;
        code: string;
        symbol: string;
    }>(untrack(() => ({ ...initial })));

    let touched = $state<Record<FieldName, boolean>>({
        name: false,
        code: false,
        symbol: false,
    });

    /**
     * Validate the form values on the client so users get feedback while typing.
     *
     * @returns A map of field names to validation messages.
     */
    function collectErrors(): Partial<Record<FieldName, string>> {
        const errors: Partial<Record<FieldName, string>> = {};

        const name = form.name.trim();

        if (!name) {
            errors.name = 'El nombre es obligatorio.';
        } else if (name.length > 20) {
            errors.name = 'El nombre no debe superar los 20 caracteres.';
        }

        const code = form.code.trim();

        if (!code) {
            errors.code = 'El código es obligatorio.';
        } else if (code.length > 5) {
            errors.code = 'El código no debe superar los 5 caracteres.';
        }

        const symbol = form.symbol.trim();

        if (!symbol) {
            errors.symbol = 'El símbolo es obligatorio.';
        } else if (symbol.length > 3) {
            errors.symbol = 'El símbolo no debe superar los 3 caracteres.';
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

    function handleCodeInput(event: Event) {
        const input = event.currentTarget as HTMLInputElement;

        form.code = input.value.toUpperCase();
        markTouched('code');
    }

    function submit(event: SubmitEvent) {
        event.preventDefault();

        touched = { name: true, code: true, symbol: true };

        if (hasClientErrors) {
            return;
        }

        form.transform((data) => {
            if (!isEdit) {
                return {
                    ...data,
                    code: data.code.toUpperCase(),
                };
            }

            const payload: Partial<typeof data> = {};

            if (data.name !== initial.name) {
                payload.name = data.name;
            }

            if (data.code !== initial.code) {
                payload.code = data.code.toUpperCase();
            }

            if (data.symbol !== initial.symbol) {
                payload.symbol = data.symbol;
            }

            return payload;
        });

        form.submit(method, action, { preserveScroll: true });
    }
</script>

<form onsubmit={submit} class="space-y-6" novalidate>
    <div class="grid gap-6 md:grid-cols-2">
        <div class="grid gap-2">
            <Label for="name">Nombre</Label>
            <Input
                id="name"
                name="name"
                bind:value={form.name}
                oninput={() => markTouched('name')}
                placeholder="Sol peruano"
                aria-invalid={visibleErrors.name ? 'true' : 'false'}
            />
            <InputError message={visibleErrors.name} />
        </div>

        <div class="grid gap-2">
            <Label for="code">Código</Label>
            <Input
                id="code"
                name="code"
                bind:value={form.code}
                oninput={handleCodeInput}
                placeholder="PEN"
                maxlength={5}
                class="uppercase"
                aria-invalid={visibleErrors.code ? 'true' : 'false'}
            />
            <InputError message={visibleErrors.code} />
        </div>

        <div class="grid gap-2">
            <Label for="symbol">Símbolo</Label>
            <Input
                id="symbol"
                name="symbol"
                bind:value={form.symbol}
                oninput={() => markTouched('symbol')}
                placeholder="S/"
                maxlength={3}
                aria-invalid={visibleErrors.symbol ? 'true' : 'false'}
            />
            <InputError message={visibleErrors.symbol} />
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
                <Link {...props} href={index()}>Cancelar</Link>
            {/snippet}
        </Button>
    </div>
</form>
