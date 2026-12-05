<?php

namespace App\Http\Controllers;

use App\Http\Requests\Configuration\UpdateConfigurationRequest;
use App\Http\Resources\ConfigurationResource;
use App\Services\ConfigurationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Inertia\Inertia;
use Inertia\Response;

class ConfigurationController extends Controller
{
    public function __construct(private ConfigurationService $configuration) {}

    /**
     * Show the form for editing the store configuration.
     */
    public function edit(): Response
    {
        return Inertia::render('configuration/Edit', [
            'configuration' => (new ConfigurationResource($this->configuration->current()))->resolve(),
        ]);
    }

    /**
     * Update the store configuration.
     */
    public function update(UpdateConfigurationRequest $request): RedirectResponse
    {
        /** @var array{name_store: string, color_primary: string, color_secondary: string, color_primary_dark: string, color_secondary_dark: string} $data */
        $data = $request->safe()->except('logo');

        $configuration = $this->configuration->current();

        $this->configuration->update($configuration, $data);

        $logo = $request->file('logo');

        if ($logo instanceof UploadedFile) {
            $this->configuration->updateLogo($configuration, $logo);
        }

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Configuración actualizada.')]);

        return to_route('configuration.edit');
    }
}
