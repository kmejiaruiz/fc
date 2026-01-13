<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\CurrencyEnum;
use App\Enums\InvoiceStatusEnum;
use App\Enums\PaymentMethodEnum;
use App\Enums\PaymentStatusEnum;
use App\Enums\PaymentTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\InvoiceRequest;
use App\Models\BankAccount;
use App\Models\Entity;
use App\Models\Invoice;
use App\Models\Serie;
use App\Services\InvoiceService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class InvoiceController extends Controller
{
    public function __construct(
        private readonly InvoiceService $invoiceService,
    ) {}

    public function index()
    {
        $invoices = Invoice::query()
            ->latest()
            ->paginate();

        return Inertia::render('dashboard/invoice/index', [
            'invoices' => $invoices,
            'stats' => [
                [
                    'title' => 'Total',
                    'value' => 0,
                    'description' => 'Total de facturas',
                ],
            ],
        ]);
    }

    public function create(Request $request)
    {
        return Inertia::render('dashboard/invoice/create', [
            'currencies' => CurrencyEnum::cases(),
            'methods' => PaymentMethodEnum::cases(),
            'methods_requiring_account' => PaymentMethodEnum::requiresBankAccount(),
            'accounts' => BankAccount::all(['id', 'bank_name', 'number', 'currency']),
            'series' => Serie::query()
                ->orderBy('prefix')
                ->get(['id', 'name', 'prefix']),
            'entities' => Inertia::optional(
                fn () => $request->entidad
                    ? Entity::query()
                        ->where('name', 'like', '%'.$request->get('entidad').'%')
                        ->orderBy('name')
                        ->limit(10)
                        ->get(['id', 'name'])
                    : []
            ),
        ]);
    }

    public function store(InvoiceRequest $request)
    {
        $created = $this->invoiceService->create($request);

        return redirect()->route('dashboard.facturas.show', $created->id);
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['items', 'user:id,name', 'payments', 'entity', 'canceller']);

        $balance = max($invoice->total - $invoice->payments->where('type', PaymentTypeEnum::PAGO)->where('status', PaymentStatusEnum::PAGADO)->sum('amount'), 0);

        return Inertia::render('dashboard/invoice/show', [
            'invoice' => $invoice,
            'balance' => $balance,
            'methods' => PaymentMethodEnum::cases(),
            'methods_requiring_account' => PaymentMethodEnum::requiresBankAccount(),
            'currencies' => CurrencyEnum::cases(),
            'accounts' => BankAccount::all(['id', 'bank_name', 'number', 'currency']),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Invoice $invoice)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Invoice $invoice)
    {
        $invoice->update([
            'status' => InvoiceStatusEnum::ANULADO,
            'canceled_at' => now(),
            'canceled_by' => auth()->id(),
            'cancellation_reason' => $request->get('cancellation_reason'),
        ]);

        return redirect()->route('dashboard.facturas.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Invoice $invoice)
    {
        //
    }
}
