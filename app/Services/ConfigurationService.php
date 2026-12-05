<?php

namespace App\Services;

use App\Models\Configuration;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ConfigurationService
{
    /**
     * Get the store configuration, creating it with defaults when missing.
     */
    public function current(): Configuration
    {
        $configuration = Configuration::query()->with('image')->oldest('id')->first();

        if ($configuration !== null) {
            return $configuration;
        }

        $configuration = Configuration::create([
            'name_store' => 'Ferretería',
            'color_primary' => '#f97316',
            'color_secondary' => '#1e293b',
            'color_primary_dark' => '#fb923c',
            'color_secondary_dark' => '#e2e8f0',
        ]);

        $configuration->image()->create(['path' => 'assets/img/logo.png']);

        return $configuration->load('image');
    }

    /**
     * Update the store configuration.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Configuration $configuration, array $data): Configuration
    {
        $configuration->fill($data)->save();

        return $configuration;
    }

    /**
     * Replace the store logo with a newly uploaded file.
     */
    public function updateLogo(Configuration $configuration, UploadedFile $file): Configuration
    {
        $oldPath = $configuration->image?->path;

        $path = $file->store('configuration', 'public');

        if (! is_string($path)) {
            throw ValidationException::withMessages([
                'logo' => __('The logo could not be uploaded.'),
            ]);
        }

        $image = $configuration->image()->firstOrNew();
        $image->path = $path;
        $image->save();

        if (is_string($oldPath) && ! str_starts_with($oldPath, 'assets/')) {
            Storage::disk('public')->delete($oldPath);
        }

        return $configuration->load('image');
    }

    /**
     * Build the CSS variables that apply the configured colors to the theme.
     *
     * @return array{light: array<string, string>, dark: array<string, string>}
     */
    public function theme(Configuration $configuration): array
    {
        return [
            'light' => [
                '--primary' => $configuration->color_primary,
                '--primary-foreground' => $this->contrastColor($configuration->color_primary),
                '--secondary' => $configuration->color_secondary,
                '--secondary-foreground' => $this->contrastColor($configuration->color_secondary),
                '--ring' => $configuration->color_primary,
                '--sidebar-primary' => $configuration->color_primary,
                '--sidebar-primary-foreground' => $this->contrastColor($configuration->color_primary),
                '--sidebar-ring' => $configuration->color_primary,
                '--chart-1' => $configuration->color_primary,
                '--chart-2' => $configuration->color_secondary,
            ],
            'dark' => [
                '--primary' => $configuration->color_primary_dark,
                '--primary-foreground' => $this->contrastColor($configuration->color_primary_dark),
                '--secondary' => $configuration->color_secondary_dark,
                '--secondary-foreground' => $this->contrastColor($configuration->color_secondary_dark),
                '--ring' => $configuration->color_primary_dark,
                '--sidebar-primary' => $configuration->color_primary_dark,
                '--sidebar-primary-foreground' => $this->contrastColor($configuration->color_primary_dark),
                '--sidebar-ring' => $configuration->color_primary_dark,
                '--chart-1' => $configuration->color_primary_dark,
                '--chart-2' => $configuration->color_secondary_dark,
            ],
        ];
    }

    /**
     * Pick a readable foreground color for the given hexadecimal background.
     */
    protected function contrastColor(string $hex): string
    {
        $hex = ltrim($hex, '#');

        if (strlen($hex) !== 6) {
            return '#ffffff';
        }

        $red = hexdec(substr($hex, 0, 2));
        $green = hexdec(substr($hex, 2, 2));
        $blue = hexdec(substr($hex, 4, 2));

        $brightness = (($red * 299) + ($green * 587) + ($blue * 114)) / 255000;

        return $brightness > 0.55 ? '#111827' : '#ffffff';
    }
}
