<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Inertia\Inertia;
use Inertia\Response;

class ResetPasswordController extends Controller
{
    public function index(Request $request): Response
    {
        if (! $request->hasValidSignature()) {
            abort(401);
        }

        return Inertia::render('auth/reset-password', [
            'resetPasswordUrl' => URL::temporarySignedRoute(
                'reset-password.store',
                now()->addMinutes(30),
                ['username' => $request->get('username')]
            ),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (! $request->hasValidSignature()) {
            abort(401);
        }

        $user = User::where('username', $request->get('username'))
            ->first();

        $user->update([
            'password' => $request->get('password'),
        ]);

        $user->tokens()->delete();

        return redirect()->route('login');
    }
}
