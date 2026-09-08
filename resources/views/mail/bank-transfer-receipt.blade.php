<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Nuevo comprobante de transferencia</title>
</head>
<body style="font-family: Arial, sans-serif; color: #18181b; line-height: 1.5;">
    <h1 style="color: #1d4ed8;">Nuevo comprobante de transferencia</h1>
    <p>Se registró el pedido <strong>{{ $order->order_number }}</strong> y su comprobante está adjunto a este correo.</p>
    <table cellpadding="6" cellspacing="0" style="border-collapse: collapse;">
        <tr><td><strong>Cliente</strong></td><td>{{ $order->customer_name }}</td></tr>
        <tr><td><strong>Correo</strong></td><td>{{ $order->customer_email }}</td></tr>
        <tr><td><strong>Celular</strong></td><td>{{ $order->customer_phone }}</td></tr>
        <tr><td><strong>Total</strong></td><td>${{ number_format((float) $order->total, 2) }}</td></tr>
        <tr><td><strong>Referencia</strong></td><td>{{ $order->payment_reference ?: 'No indicada' }}</td></tr>
        <tr><td><strong>Estado</strong></td><td>Pendiente de revisión</td></tr>
    </table>
    <p>El archivo también permanece protegido en el panel administrativo para su validación.</p>
    <p style="font-size: 12px; color: #71717a;">WEPI COMP Store — notificación automática.</p>
</body>
</html>
