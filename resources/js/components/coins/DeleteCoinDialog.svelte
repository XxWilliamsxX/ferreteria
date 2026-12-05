<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import Trash2 from '@lucide/svelte/icons/trash-2';
    import CoinController from '@/actions/App/Http/Controllers/CoinController';
    import InputError from '@/components/InputError.svelte';
    import { Button } from '@/components/ui/button';
    import {
        Dialog,
        DialogClose,
        DialogContent,
        DialogDescription,
        DialogFooter,
        DialogTitle,
        DialogTrigger,
    } from '@/components/ui/dialog';
    import type { Coin } from '@/types';

    let {
        coin,
    }: {
        coin: Coin;
    } = $props();
</script>

<Dialog>
    <DialogTrigger asChild>
        {#snippet children(props)}
            <Button
                {...props}
                variant="ghost"
                size="icon"
                class="text-destructive hover:text-destructive"
                aria-label="Eliminar moneda"
            >
                <Trash2 class="size-4" />
            </Button>
        {/snippet}
    </DialogTrigger>
    <DialogContent>
        <Form
            {...CoinController.destroy.form(coin.id)}
            class="space-y-6"
            options={{ preserveScroll: true }}
        >
            {#snippet children({ errors, processing })}
                <div class="space-y-3">
                    <DialogTitle>¿Eliminar {coin.name}?</DialogTitle>
                    <DialogDescription>
                        Esta acción no se puede deshacer. La moneda se
                        eliminará permanentemente del sistema.
                    </DialogDescription>
                </div>

                <InputError message={errors.coin} />

                <DialogFooter class="gap-2">
                    <DialogClose asChild>
                        {#snippet children(closeProps)}
                            <Button {...closeProps} variant="secondary">
                                Cancelar
                            </Button>
                        {/snippet}
                    </DialogClose>

                    <Button
                        type="submit"
                        variant="destructive"
                        disabled={processing}
                    >
                        Eliminar moneda
                    </Button>
                </DialogFooter>
            {/snippet}
        </Form>
    </DialogContent>
</Dialog>
