@php
    $pageProps = is_array($page ?? null) ? $page : [];
    $sharedConfiguration = data_get($pageProps, 'props.configuration');
    $theme = data_get($pageProps, 'props.theme', []);
    $logoUrl = data_get($sharedConfiguration, 'logo_url');
    $appName = data_get($pageProps, 'props.name', config('app.name', 'Laravel'));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"  @class(['dark' => ($appearance ?? 'system') == 'dark'])>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        @if ($logoUrl)
            <link rel="icon" href="{{ $logoUrl }}">
            <link rel="apple-touch-icon" href="{{ $logoUrl }}">
        @else
            <link rel="icon" href="/favicon.ico" sizes="any">
            <link rel="icon" href="/favicon.svg" type="image/svg+xml">
            <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        @endif

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.ts'])
        <x-inertia::head>
            <title>{{ $appName }}</title>
        </x-inertia::head>

        @if (! empty($theme))
            <style>
                html:root {
                    @foreach (($theme['light'] ?? []) as $variable => $value)
                        {{ $variable }}: {{ $value }};
                    @endforeach
                }

                html.dark {
                    @foreach (($theme['dark'] ?? []) as $variable => $value)
                        {{ $variable }}: {{ $value }};
                    @endforeach
                }
            </style>
        @endif
    </head>
    <body class="font-sans antialiased">
        <x-inertia::app />
    </body>
</html>
