<?php

namespace App\Services;

use App\Enums\InvoiceStatusEnum;
use App\Models\Invoice;
use App\Models\Serie;
use Illuminate\Support\Facades\Auth;

class InvoiceService
{
    public function create($request)
    {
        $serie = null;

        if ($request->serie_id) {
            $serie = Serie::where('id', $request->serie_id)->value('prefix');
        }

        $invoice = Invoice::create([
            ...$request->except('items'),
            'serie' => $serie,
            'number' => Invoice::where('serie', $request->serie)->where('type', $request->type)->max('number') + 1,
            'date' => now(),
            'user_id' => Auth::id(),
            'status' => InvoiceStatusEnum::EMITIDO,
        ]);

        $invoice->items()->createMany($request->items);

        return $invoice;
    }
}
