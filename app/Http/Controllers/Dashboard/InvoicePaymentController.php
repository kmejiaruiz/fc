<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\PaymentStatusEnum;
use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Inertia\Inertia;

class InvoicePaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Invoice $invoice) {}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Invoice $invoice, Payment $payment)
    {
        return Inertia::render('dashboard/invoice/payment/show', [
            'invoice' => $invoice,
            'payment' => $payment->load(['user:id,name', 'bankAccount:id,bank_name,number', 'canceller']),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Invoice $invoice)
    {
        //
    }

    public function update(Request $request, $invoice, Payment $payment)
    {
        if (! $payment->created_at->isCurrentDay()) {
            return redirect()->back()->withErrors(['message' => 'Solo se pueden anular pagos realizados el mismo día.']);
        }

        // TODO: validar que no se haya arqueado

        $payment->update([
            'status' => PaymentStatusEnum::ANULADO,
            'canceled_at' => now(),
            'canceled_by' => auth()->id(),
            'cancellation_reason' => $request->get('cancellation_reason'),
        ]);

        return redirect()->route('dashboard.facturas.show', $invoice);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Invoice $invoice)
    {
        //
    }
}
