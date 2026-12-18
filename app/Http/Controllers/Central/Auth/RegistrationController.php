<?php

namespace App\Http\Controllers\Central\Auth;

use App\Http\Controllers\Central\Controller;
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
