<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Arqueo de Caja</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 16px;
        }
        h1 {
            text-align: center;
            margin-bottom: 10px;
        }
        .section {
            margin-bottom: 15px;
        }
        .section p {
            margin: 2px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        table, th, td {
            border: 1px solid #555;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        .totals {
            text-align: right;
        }
    </style>
</head>
<body>

<h1>Arqueo de caja</h1>

<div class="section">
    <p><strong>Realizado el:</strong> {{ $cashCount->created_at->format('d/m/Y h:i A') }}</p>
    <p><strong>Realizado por:</strong> {{ $cashCount->creator->name }}</p>
</div>

<div class="section">
    <p><strong>Desde:</strong> {{ $cashCount->from->format('d/m/Y h:i A') }}</p>
    <p><strong>Hasta:</strong> {{ $cashCount->to->format('d/m/Y h:i A') }}</p>
    <p><strong>Cobrador:</strong> {{ $cashCount->user?->name }}</p>
</div>

<div class="section">
    <p><strong>Total a arquear:</strong> {{ $cashCount->formatted['total_to_pay'] }}</p>
    <p><strong>Total arqueado:</strong> {{ $cashCount->formatted['total_paid'] }}</p>
</div>

<div class="section">
    <p><strong>Diferencia:</strong> {{ $cashCount->formatted['difference'] }}</p>
    <p><strong>Cantidad de pagos:</strong> {{ $cashCount->payments_count }}</p>
</div>

<div class="section">
    <p><strong>Notas:</strong> {{ $cashCount->notes ?? 'Ninguna' }}</p>
</div>

<table>
    <thead>
    <tr>
        <th>Denominación</th>
        <th>Cantidad</th>
        <th>Subtotal</th>
    </tr>
    </thead>
    <tbody>
    @foreach($denominations as $denomination)
        <tr>
            <td>{{ $denomination->symbol }} {{ $denomination->formatted['amount'] }}</td>
            <td>{{ $denomination->quantity }}</td>
            <td>{{ $denomination->symbol }} {{ $denomination->formatted['total'] }}</td>
        </tr>
    @endforeach
    </tbody>
    <tfoot>
    <tr>
        <td colspan="2" class="totals"><strong>Total:</strong></td>
        <td>{{ $cashCount->formatted['total_paid'] }}</td>
    </tr>
    <tr>
        <td colspan="2" class="totals"><strong>Diferencia:</strong></td>
        <td>{{ $cashCount->formatted['difference'] }}</td>
    </tr>
    </tfoot>
</table>

</body>
</html>
