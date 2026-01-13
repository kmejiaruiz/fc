<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;

class PaymentPdfController extends Controller
{
    public function __invoke(Payment $payment)
    {
        $pdf = Pdf::loadView('pdf.payment', [
            'company' => $payment->company,
            'payment' => $payment->load('invoice', 'user'),
        ]);

        $pdf->setPaper([0, 0, 165, 280]);

        $pdf->setOptions(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);

        return $pdf->download("recibo-{$payment->code}.pdf");
    }
}
