<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\InvoiceStatusEnum;
use App\Enums\PaymentStatusEnum;
use App\Enums\PaymentTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentRequest;
use App\Models\Invoice;
use App\Models\Payment;

class PaymentController extends Controller
{
    public function store(PaymentRequest $request)
    {
        $invoice = Invoice::findOrFail($request->invoice_id);
        $validated = $request->validated();

        $totalPaid = $invoice
            ->payments()
            ->where('status', PaymentStatusEnum::PAGADO)
            ->where('type', PaymentTypeEnum::PAGO)
            ->sum('amount');

        $total = $totalPaid + $validated['amount'];

        if ($total > $invoice->total) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'amount' => 'El monto del pago excede el total de la factura',
            ]);
        }

        $validated = array_merge($validated, [
            'date' => now(),
            'type' => PaymentTypeEnum::PAGO,
            'status' => PaymentStatusEnum::PAGADO,
            'serie' => $invoice->serie,
            'user_id' => auth()->id(),
            'balance' => max($invoice->total - $total, 0),
            'number' => Payment::query()
                ->where('serie', $invoice->serie)
                ->max('number') + 1,
        ]);

        Payment::create($validated);

        if ($validated['exchange_rate'] && ! $invoice->exchange_rate) {
            $invoice->update([
                'exchange_rate' => $validated['exchange_rate'],
            ]);
        }

        if ($total < $invoice->total && $invoice->status === InvoiceStatusEnum::EMITIDO) {
            $invoice->update([
                'status' => InvoiceStatusEnum::PARCIAL,
            ]);
        } elseif ($total == $invoice->total) {
            $invoice->update([
                'status' => InvoiceStatusEnum::PAGADO,
            ]);
        }

        return back();
    }
}
