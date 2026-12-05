<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class ImpersonateController extends Controller
{
    public function start(User $user): RedirectResponse
    {
        $admin = Auth::user();

        if ($admin === null || ! $admin->can('roles.manage')) {
            abort(403);
        }

        if ($admin->is($user)) {
            return redirect()->route('member.dashboard');
        }

        Session::put('impersonator_id', $admin->id);

        Auth::login($user);

        return redirect()->route('member.dashboard');
    }

    public function stop(): RedirectResponse
    {
        $impersonatorId = Session::get('impersonator_id');

        if ($impersonatorId === null) {
            return redirect()->route('member.dashboard');
        }

        $admin = User::find($impersonatorId);

        Session::forget('impersonator_id');

        if ($admin !== null) {
            Auth::login($admin);
        }

        return redirect()->route('participants');
    }
}
