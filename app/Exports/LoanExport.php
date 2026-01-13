<?php

namespace App\Exports;

use App\Models\Loan;
use Maatwebsite\Excel\Concerns\FromView;

class LoanExport implements FromView
{
    public function view(): \Illuminate\Contracts\View\View
    {
        return view('exports.loans', [
            'loans' => Loan::query()
                ->with(['entidades', 'user:id,name', 'authorizer:id,name', 'payments'])
                ->withSum('payments as total_paid', 'amount_paid')
                ->get(),
        ]);
    }
}
