<?php

namespace App\Platform\Actions;

use App\Models\User;
use App\SaaS\Tenant\Services\GymResolver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginOwnerAction
{
    public function __construct(protected GymResolver $tenantResolver)
    {
    }

    public function handle(User $owner, Request $request): RedirectResponse
    {
        Auth::login($owner);

        $request->session()->regenerate();

        $this->tenantResolver->clear();
        $this->tenantResolver->current();

        return redirect()->route('platform.choose-subscription');
    }
}
