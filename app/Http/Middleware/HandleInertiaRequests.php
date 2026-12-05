<?php

namespace App\Http\Middleware;

use App\Http\Resources\ConfigurationResource;
use App\Http\Resources\UserResource;
use App\Services\ConfigurationService;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    public function __construct(private ConfigurationService $configuration) {}

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $configuration = $this->configuration->current();

        return [
            ...parent::share($request),
            'name' => $configuration->name_store,
            'configuration' => (new ConfigurationResource($configuration))->resolve(),
            'theme' => $this->configuration->theme($configuration),
            'auth' => [
                'user' => $request->user()
                    ? (new UserResource($request->user()->loadMissing('role')))->resolve()
                    : null,
            ],
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
        ];
    }
}
