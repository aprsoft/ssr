<?php

namespace App\Http\Controllers\Central\Auth;

use App\Http\Controllers\Central\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    public function create(): View
    {
        return view('pages.central.auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(tenant() === null, 403);
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        Password::broker('central_users')->sendResetLink(
            $request->only('email')
        );

        return back()->with('status', __('A reset link will be sent if the account exists.'));
    }
}

