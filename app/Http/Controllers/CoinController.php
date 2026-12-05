<?php

namespace App\Http\Controllers;

use App\Enums\Status;
use App\Http\Requests\Coins\IndexCoinRequest;
use App\Http\Requests\Coins\StoreCoinRequest;
use App\Http\Requests\Coins\UpdateCoinRequest;
use App\Http\Requests\Coins\UpdateCoinStatusRequest;
use App\Http\Resources\CoinResource;
use App\Models\Coin;
use App\Services\CoinService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class CoinController extends Controller
{
    public function __construct(private CoinService $coins) {}

    /**
     * Display a paginated listing of coins.
     */
    public function index(IndexCoinRequest $request): Response
    {
        /** @var array{search?: string|null, status?: string|null} $filters */
        $filters = $request->validated();

        return Inertia::render('coins/Index', [
            'coins' => $this->coins->paginate($filters),
            'filters' => $filters,
        ]);
    }

    /**
     * Show the form for creating a new coin.
     */
    public function create(): Response
    {
        return Inertia::render('coins/Create');
    }

    /**
     * Store a newly created coin.
     */
    public function store(StoreCoinRequest $request): RedirectResponse
    {
        /** @var array{name: string, code: string, symbol: string} $data */
        $data = $request->validated();

        $this->coins->create($data);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Moneda creada.')]);

        return to_route('coins.index');
    }

    /**
     * Show the form for editing the specified coin.
     */
    public function edit(Coin $coin): Response
    {
        return Inertia::render('coins/Edit', [
            'coin' => (new CoinResource($coin))->resolve(),
        ]);
    }

    /**
     * Update the specified coin.
     */
    public function update(UpdateCoinRequest $request, Coin $coin): RedirectResponse
    {
        /** @var array{name?: string, code?: string, symbol?: string} $data */
        $data = $request->validated();

        $this->coins->update($coin, $data);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Moneda actualizada.')]);

        return to_route('coins.index');
    }

    /**
     * Toggle the status of the specified coin.
     */
    public function updateStatus(UpdateCoinStatusRequest $request, Coin $coin): RedirectResponse
    {
        $this->coins->updateStatus($coin, Status::from($request->validated('status')));

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Estado de la moneda actualizado.')]);

        return back();
    }

    /**
     * Remove the specified coin.
     */
    public function destroy(Coin $coin): RedirectResponse
    {
        $this->coins->delete($coin);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Moneda eliminada.')]);

        return to_route('coins.index');
    }
}
