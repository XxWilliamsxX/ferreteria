<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import Trash2 from '@lucide/svelte/icons/trash-2';
    import UserController from '@/actions/App/Http/Controllers/UserController';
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
    import type { User } from '@/types';

    let {
        user,
    }: {
        user: User;
    } = $props();

    const canDelete = $derived(user.can_be_deleted !== false);
</script>

{#if !canDelete}
    <Button
        variant="ghost"
        size="icon"
        class="text-muted-foreground"
        aria-label="This user cannot be deleted"
        title="This user has related records or is the last administrator, so it cannot be deleted."
        disabled
    >
        <Trash2 class="size-4" />
    </Button>
{:else}
    <Dialog>
        <DialogTrigger asChild>
            {#snippet children(props)}
                <Button
                    {...props}
                    variant="ghost"
                    size="icon"
                    class="text-destructive hover:text-destructive"
                    aria-label="Delete user"
                >
                    <Trash2 class="size-4" />
                </Button>
            {/snippet}
        </DialogTrigger>
        <DialogContent>
            <Form
                {...UserController.destroy.form(user.id)}
                class="space-y-6"
                options={{ preserveScroll: true }}
            >
                {#snippet children({ errors, processing })}
                    <div class="space-y-3">
                        <DialogTitle>Delete {user.username}?</DialogTitle>
                        <DialogDescription>
                            This action cannot be undone. The user account and
                            its access to the application will be permanently
                            removed.
                        </DialogDescription>
                    </div>

                    <InputError message={errors.user} />

                    <DialogFooter class="gap-2">
                        <DialogClose asChild>
                            {#snippet children(closeProps)}
                                <Button {...closeProps} variant="secondary">
                                    Cancel
                                </Button>
                            {/snippet}
                        </DialogClose>

                        <Button
                            type="submit"
                            variant="destructive"
                            disabled={processing}
                        >
                            Delete user
                        </Button>
                    </DialogFooter>
                {/snippet}
            </Form>
        </DialogContent>
    </Dialog>
{/if}
