<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\CompanyRequest;
use App\Models\Company;

class CompanyController extends Controller
{
    public function update(CompanyRequest $request)
    {
        Company::where('id', auth()->user()->company_id)
            ->update([
                ...$request->validated(),
                'default_currency' => $request->billing_currency ?? $request->default_currency,
                'exchange_rate' => $request->billing_currency ? null : $request->exchange_rate,
            ]);

        return bacK();
    }
}
