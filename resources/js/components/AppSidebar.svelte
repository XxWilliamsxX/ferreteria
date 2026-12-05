<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import Coins from '@lucide/svelte/icons/coins';
    import LayoutGrid from '@lucide/svelte/icons/layout-grid';
    import Store from '@lucide/svelte/icons/store';
    import Users from '@lucide/svelte/icons/users';
    import type { Snippet } from 'svelte';
    import AppLogo from '@/components/AppLogo.svelte';
    import NavMain from '@/components/NavMain.svelte';
    import NavUser from '@/components/NavUser.svelte';
    import {
        Sidebar,
        SidebarContent,
        SidebarFooter,
        SidebarHeader,
        SidebarMenu,
        SidebarMenuButton,
        SidebarMenuItem,
    } from '@/components/ui/sidebar';
    import { toUrl } from '@/lib/utils';
    import { edit as configurationEdit } from '@/routes/configuration';
    import { index as coinsIndex } from '@/routes/coins';
    import { dashboard } from '@/routes';
    import { index as usersIndex } from '@/routes/users';
    import type { NavItem } from '@/types';

    let {
        children,
    }: {
        children?: Snippet;
    } = $props();

    const isAdmin = $derived(
        page.props.auth.user?.role?.name === 'admin',
    );

    const mainNavItems: NavItem[] = $derived([
        {
            title: 'Dashboard',
            href: dashboard(),
            icon: LayoutGrid,
        },
        ...(isAdmin
            ? [
                  {
                      title: 'Users',
                      href: usersIndex(),
                      icon: Users,
                  },
              ]
            : []),
    ]);

    const configurationNavItems: NavItem[] = $derived([
        {
            title: 'Monedas',
            href: coinsIndex(),
            icon: Coins,
        },
        {
            title: 'Tienda',
            href: configurationEdit(),
            icon: Store,
        },
    ]);
</script>

<Sidebar collapsible="icon" variant="inset">
    <SidebarHeader>
        <SidebarMenu>
            <SidebarMenuItem>
                <SidebarMenuButton size="lg" asChild>
                    {#snippet children(props)}
                        <Link
                            {...props}
                            href={toUrl(dashboard())}
                            class={props.class}
                        >
                            <AppLogo />
                        </Link>
                    {/snippet}
                </SidebarMenuButton>
            </SidebarMenuItem>
        </SidebarMenu>
    </SidebarHeader>

    <SidebarContent>
        <NavMain items={mainNavItems} />
        {#if isAdmin}
            <NavMain items={configurationNavItems} label="Configuración" />
        {/if}
    </SidebarContent>

    <SidebarFooter>
        <NavUser />
    </SidebarFooter>
</Sidebar>
{@render children?.()}
