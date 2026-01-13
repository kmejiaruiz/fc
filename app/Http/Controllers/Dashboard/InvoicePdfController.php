<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoicePdfController extends Controller
{
    public function __invoke(Invoice $invoice)
    {
        $itemsCount = $invoice->items->count();

        $baseHeight = 270;
        $rowHeight = 30;
        $dynamicHeight = $baseHeight + ($itemsCount * $rowHeight);

        $pdf = Pdf::loadView('pdf.invoice', [
            'invoice' => $invoice,
            'company' => $invoice->company,
            'items' => $invoice->items,
        ]);

        $pdf->setPaper([0, 0, 165, $dynamicHeight]);

        $pdf->setOptions(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);

        return $pdf->download("factura-{$invoice->code}.pdf");
    }
}
