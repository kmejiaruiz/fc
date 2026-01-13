<table>
    <thead>
    <tr>
        <th>PRESTAMO ID</th>
        <th>CODIGO</th>
        <th>CREADO</th>
        <th>CREADO POR</th>
        <th>AUTORIZADO</th>
        <th>AUTORIZADO POR</th>
        <th>ESTADO</th>
        <th>INICIO</th>
        <th>FIN</th>
        <th>FRECUENCIA DE COBRO</th>
        <th>MONTO</th>
        <th>INTERES</th>
        <th>IMPORTE EXTRA</th>
        <th>TOTAL A PAGAR</th>
        <th>ABONADO</th>
        <th>SALDO PENDIENTE</th>
        <th>MONTO VENCIDO</th>
        <th>CLIENTE</th>
        <th>CEDULA</th>
        <th>CELULAR</th>
        <th>DIRECCION</th>
        <th>REFERENCIA</th>
    </tr>
    </thead>
    <tbody>
    @foreach($loans as $loan)
        <tr>
            <td>{{ $loan->id }}</td>
            <td>{{ $loan->code }}</td>
            <td>{{ $loan->created_at }}</td>
            <td>{{ $loan->user?->name }}</td>
            <td>{{ $loan->authorized_at }}</td>
            <td>{{ $loan->authorizer?->name }}</td>
            <td>{{ $loan->status }}</td>
            <td>{{ $loan->start_date }}</td>
            <td>{{ $loan->end_date }}</td>
            <td>{{ $loan->frequency }}</td>
            <td>{{ $loan->amount }}</td>
            <td>{{ $loan->interest_amount }}</td>
            <td>{{ $loan->extra_interest }}</td>
            <td>{{ $loan->total_amount }}</td>
            <td>{{ $loan->balance['paid_raw'] }}</td>
            <td>{{ $loan->balance['pending_raw'] }}</td>
            <td>{{ $loan->expired_payments['amount_raw'] }}</td>
            <td>{{ $loan->client->name }}</td>
            <td>{{ $loan->client->identification_number }}</td>
            <td>{{ $loan->client->phone }}</td>
            <td>{{ $loan->client->address }}</td>
            <td>{{ $loan->client->reference }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
