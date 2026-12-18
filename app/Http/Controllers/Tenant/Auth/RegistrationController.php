<?php

namespace App\Http\Controllers\Tenant\Auth;

use App\Http\Controllers\Tenant\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    // Administrative accounts are provisioned through the authorized users module.
    public function create(): View
    {
        abort(403);
    }

    public function store(Request $request): RedirectResponse
    {
        abort(403);
    }
}
