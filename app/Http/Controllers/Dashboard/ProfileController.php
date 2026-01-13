<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\CurrencyEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileRequest;
use Inertia\Inertia;

class ProfileController extends Controller
{
    public function index()
    {
        return Inertia::render('dashboard/profile/profile-index', [
            'currencies' => CurrencyEnum::cases(),
        ]);
    }

    public function update(ProfileRequest $request)
    {
        auth()->user()->update($request->validated());

        return back();
    }
}
