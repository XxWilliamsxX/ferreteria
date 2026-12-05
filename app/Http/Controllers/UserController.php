<?php

namespace App\Http\Controllers;

use App\Enums\Status;
use App\Http\Requests\Users\IndexUserRequest;
use App\Http\Requests\Users\StoreUserRequest;
use App\Http\Requests\Users\UpdateUserRequest;
use App\Http\Requests\Users\UpdateUserStatusRequest;
use App\Http\Resources\RoleResource;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function __construct(private UserService $users) {}

    /**
     * Display a paginated listing of users.
     */
    public function index(IndexUserRequest $request): Response
    {
        /** @var array{search?: string|null, role_id?: int|string|null, status?: string|null} $filters */
        $filters = $request->validated();

        return Inertia::render('users/Index', [
            'users' => $this->users->paginate($filters),
            'filters' => $filters,
            'roles' => RoleResource::collection($this->users->roleOptions())->resolve(),
        ]);
    }

    /**
     * Show the form for creating a new user.
     */
    public function create(): Response
    {
        return Inertia::render('users/Create', [
            'roles' => RoleResource::collection($this->users->roleOptions())->resolve(),
        ]);
    }

    /**
     * Store a newly created user.
     */
    public function store(StoreUserRequest $request): RedirectResponse
    {
        /** @var array{username: string, email: string, password: string, role_id: int|string, must_change_password?: bool|string|null} $data */
        $data = $request->validated();

        $this->users->create($data);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('User created.')]);

        return to_route('users.index');
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user): Response
    {
        $user->loadMissing('role');

        return Inertia::render('users/Edit', [
            'user' => (new UserResource($user))->resolve(),
            'roles' => RoleResource::collection($this->users->roleOptions())->resolve(),
        ]);
    }

    /**
     * Update the specified user.
     */
    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        /** @var array{username?: string, email?: string, role_id?: int|string, password?: string|null, must_change_password?: bool|string|null} $data */
        $data = $request->validated();

        $this->users->update($user, $data);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('User updated.')]);

        return to_route('users.index');
    }

    /**
     * Toggle the status of the specified user.
     */
    public function updateStatus(UpdateUserStatusRequest $request, User $user): RedirectResponse
    {
        $this->users->updateStatus($user, Status::from($request->validated('status')));

        Inertia::flash('toast', ['type' => 'success', 'message' => __('User status updated.')]);

        return back();
    }

    /**
     * Remove the specified user.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        $deletingSelf = $request->user()?->is($user) ?? false;

        $this->users->delete($user);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('User deleted.')]);

        if ($deletingSelf) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return to_route('login');
        }

        return to_route('users.index');
    }
}
