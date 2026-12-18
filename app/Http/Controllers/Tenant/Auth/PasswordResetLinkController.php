<?php

namespace App\Http\Controllers\Tenant\Auth;

use App\Http\Controllers\Tenant\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    public function create(): View
    {
        return view('pages.tenant.auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(tenant() !== null, 403);
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        Password::broker('tenant_users')->sendResetLink(
            array_merge($request->only('email'), ['is_active' => true])
        );

        return back()->with('status', __('A reset link will be sent if the account exists.'));
    }
}

