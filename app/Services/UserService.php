<?php

namespace App\Services;

use App\Enums\CurrencyEnum;
use App\Enums\StatusEnum;
use App\Models\Company;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserService
{
    public function register($request): void
    {
        $company = Company::create([
            'name' => $request->company,
            'status' => StatusEnum::ACTIVO,
            'default_currency' => CurrencyEnum::USD,
            'billing_currency' => CurrencyEnum::USD,
        ]);

        $user = User::create([
            ...$request->validated(),
            'status' => StatusEnum::ACTIVO,
            'company_id' => $company->id,
        ]);

        Auth::login($user);
    }
}
