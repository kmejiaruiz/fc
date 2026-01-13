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

    <div>RECIBO DE {{ $payment->type }}</div>
    <div>No: {{ $payment->code }}</div>
    <div>{{ $payment->created_at }}</div>
    <div>Cajero: {{ $payment->user->name }}</div>

    <div class="separator"></div>

    <div>FACTURA: {{ $payment->invoice->code }}</div>
    <div>MÉTODO: {{ $payment->method }}</div>
    <div style="margin-bottom: 40px">REF: {{ $payment->reference ?? '-' }}</div>
    <div>MONEDA: {{ $payment->original_currency }}</div>
    <div>MONTO: {{ round($payment->original_amount, 2) }}</div>

    <div class="separator"></div>

    <div class="center">Firma</div>

    <div class="center bold">¡Gracias por su pago!</div>
</body>

</html>
