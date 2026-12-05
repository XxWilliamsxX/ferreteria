<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\PasswordUpdateRequest;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ChangePasswordController extends Controller
{
    public function __construct(private UserService $users) {}

    /**
     * Show the password change form.
     */
    public function edit(Request $request): Response
    {
        return Inertia::render('password/Change', [
            'forced' => (bool) $request->user()?->must_change_password,
        ]);
    }

    /**
     * Update the authenticated user's password.
     */
    public function update(PasswordUpdateRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $this->users->changePassword($user, $request->password);

        Inertia::flash('toast', ['type' => 'success', 'message' => __('Password updated.')]);

        return to_route('dashboard');
    }
}
