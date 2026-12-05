import { router } from '@inertiajs/svelte';

type ConfigurationTheme = {
    light?: Record<string, string>;
    dark?: Record<string, string>;
};

/**
 * Build the stylesheet that scopes the configured colors to light and dark mode.
 */
function buildThemeStylesheet(theme: ConfigurationTheme): string {
    const declarations = (variables?: Record<string, string>): string =>
        Object.entries(variables ?? {})
            .map(([variable, value]) => `${variable}: ${value};`)
            .join(' ');

    return `html:root { ${declarations(theme.light)} } html.dark { ${declarations(theme.dark)} }`;
}

/**
 * Replace the live theme variables so color changes apply without a full reload.
 */
function applyConfigurationTheme(theme?: ConfigurationTheme): void {
    if (!theme) {
        return;
    }

    let style = document.getElementById(
        'configuration-theme',
    ) as HTMLStyleElement | null;

    if (!style) {
        style = document.createElement('style');
        style.id = 'configuration-theme';
        document.head.appendChild(style);
    }

    style.textContent = buildThemeStylesheet(theme);
}

/**
 * Keep the configured colors in sync after every Inertia navigation.
 */
export function initializeConfigurationTheme(): void {
    router.on('navigate', (event) => {
        applyConfigurationTheme(
            event.detail.page.props.theme as ConfigurationTheme | undefined,
        );
    });
}
