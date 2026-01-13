<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <style>
        {!! file_get_contents(public_path('css/thermal.css')) !!}
    </style>
</head>

<body>
    <div class="center">
        <div class="bold">{{ $company->name }}</div>
        @if ($company->tax_id)
            <div>RUC: {{ $company->tax_id }}</div>
        @endif
        @if ($company->phone)
            <div>Tel: {{ $company->phone }}</div>
        @endif
        @if ($company->website)
            <div>{{ $company->website }}</div>
        @endif
    </div>

    <div class="separator"></div>

    <div>FACTURA DE {{ $invoice->type }}</div>
    <div>No: {{ $invoice->code }}</div>
    <div>{{ $invoice->created_at }}</div>

    <div class="separator"></div>

    <table>
        <thead>
            <tr class="bold">
                <td class="description-cell">Desc.</td>
                <td class="qty-cell">Qt.</td>
                <td class="total-cell">T.</td>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                <tr>
                    <td class="description-cell">
                        {{ \Illuminate\Support\Str::limit($item->description, 60, '...') }}
                    </td>
                    <td class="qty-cell">{{ $item->quantity }}</td>
                    <td class="total-cell">{{ number_format($item->total_price, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="separator"></div>

    <table>
        <tr>
            <td class="bold">Subtotal</td>
            <td class="right">{{ number_format($invoice->subtotal, 2) }}</td>
        </tr>
        <tr>
            <td class="bold">Descuento</td>
            <td class="right">{{ number_format($invoice->discount, 2) }}</td>
        </tr>
        <tr class="bold">
            <td>TOTAL</td>
            <td class="right">{{ number_format($invoice->total, 2) }}</td>
        </tr>
    </table>

    <div class="separator"></div>

    <div>MONEDA: {{ $invoice->currency }}</div>

    @if ($invoice->exchange_rate)
        <div>T.V: {{ number_format($invoice->exchange_rate, 2) }}</div>
    @endif

    <div class="separator"></div>

    <div class="center bold">¡Gracias por su compra!</div>
</body>

</html>
