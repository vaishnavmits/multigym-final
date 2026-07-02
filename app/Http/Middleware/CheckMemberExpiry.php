<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Member;
use Carbon\Carbon;

class CheckMemberExpiry
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if ($user && $user->role === 'member') {

            $member = Member::where('user_id', $user->id)->first();

            if ($member && Carbon::parse($member->expiry_date)->lt(Carbon::today())) {

                return redirect()
                    ->route('members.expired')
                    ->with('error', 'Your membership has expired. Please renew.');
            }
        }

        return $next($request);
    }
}