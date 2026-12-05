import { createInertiaApp, page } from '@inertiajs/svelte';
import AppLayout from '@/layouts/AppLayout.svelte';
import AuthLayout from '@/layouts/AuthLayout.svelte';
import SettingsLayout from '@/layouts/settings/Layout.svelte';
import { initializeConfigurationTheme } from '@/lib/configuration-theme';
import { initializeFlashToast } from '@/lib/flash-toast';
import { initializeTheme } from '@/lib/theme.svelte';

void createInertiaApp({
    title: (title) => {
        const appName =
            page.props.name || import.meta.env.VITE_APP_NAME || 'Laravel';

        return title ? `${title} - ${appName}` : appName;
    },
    layout: (name) => {
        switch (true) {
            case name === 'Welcome':
                return null;
            case name.startsWith('auth/'):
            case name === 'password/Change':
                return AuthLayout;
            case name.startsWith('settings/'):
                return [AppLayout, SettingsLayout];
            default:
                return AppLayout;
        }
    },
    progress: {
        color: '#4B5563',
    },
});

// This will set light / dark mode on page load...
initializeTheme();

// This keeps the configured store colors in sync after each visit...
initializeConfigurationTheme();

// This will listen for flash toast data from the server...
initializeFlashToast();
