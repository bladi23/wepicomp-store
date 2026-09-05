<x-layouts::app title="Confirmar pedido">
    <div class="mx-auto w-full max-w-7xl">
        <div>
            <p class="text-sm font-medium text-blue-600 dark:text-blue-400">Envío nacional con Tramaco Express</p>
            <h1 class="mt-1 text-3xl font-semibold text-zinc-950 dark:text-white">Datos de entrega y pago</h1>
            <p class="mt-1 text-sm text-zinc-500">Completa información real y verificable para gestionar correctamente el despacho.</p>
        </div>

        @if ($errors->any())
            <div class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $errors->first() }}</div>
        @endif

        <div class="mt-6 grid items-start gap-6 lg:grid-cols-[1fr_380px]">
            <form method="POST" action="{{ route('checkout.store') }}" enctype="multipart/form-data" class="space-y-6" id="checkout-form">
                @csrf
                <section class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                    <h2 class="text-lg font-semibold">1. Identificación y contacto</h2>
                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <flux:input name="customer_name" label="Nombres y apellidos" :value="old('customer_name', auth()->user()->name)" required />
                        <flux:input name="recipient_name" label="Persona que recibe" :value="old('recipient_name', auth()->user()->name)" required />
                        <flux:select name="identification_type" label="Tipo de identificación" required><option value="cedula" @selected(old('identification_type') === 'cedula')>Cédula</option><option value="ruc" @selected(old('identification_type') === 'ruc')>RUC</option></flux:select>
                        <flux:input name="identification_number" label="Cédula o RUC" inputmode="numeric" :value="old('identification_number')" required />
                        <flux:input name="company" label="Empresa (opcional)" :value="old('company')" />
                        <flux:input name="customer_email" label="Correo electrónico" type="email" :value="old('customer_email', auth()->user()->email)" required />
                        <flux:input name="customer_phone" label="Celular principal" :value="old('customer_phone')" required />
                        <flux:input name="alternate_phone" label="Teléfono alternativo (opcional)" :value="old('alternate_phone')" />
                    </div>
                </section>

                <section class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                    <h2 class="text-lg font-semibold">2. Dirección para Tramaco Express</h2>
                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <flux:input name="province" label="Provincia" :value="old('province', 'Santo Domingo de los Tsáchilas')" required />
                        <flux:input name="city" label="Cantón o ciudad" :value="old('city', 'Santo Domingo')" required />
                        <flux:input name="parish" label="Parroquia o sector" :value="old('parish')" required />
                        <flux:input name="address_line1" label="Calle principal y número" :value="old('address_line1')" required />
                        <div class="sm:col-span-2"><flux:input name="address_line2" label="Calle secundaria (opcional)" :value="old('address_line2')" /></div>
                        <div class="sm:col-span-2"><flux:textarea name="address_reference" label="Referencia precisa de ubicación" rows="2" required>{{ old('address_reference') }}</flux:textarea></div>
                        <div class="sm:col-span-2"><flux:textarea name="notes" label="Indicaciones adicionales (opcional)" rows="2">{{ old('notes') }}</flux:textarea></div>
                    </div>
                    <div class="mt-5 rounded-xl bg-blue-50 p-4 text-sm text-blue-900 dark:bg-blue-950 dark:text-blue-100"><strong>Tarifa:</strong> $15,00 por envío; si el pedido incluye monitor, $20,00. Los días promocionales o el cupón <strong>ENVIOGRATIS</strong> eliminan este costo.</div>
                </section>

                <section class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                    <h2 class="text-lg font-semibold">3. Forma de pago</h2>
                    <div class="mt-5 grid gap-3">
                        @foreach(['cash' => 'Efectivo', 'bank_transfer' => 'Depósito o transferencia', 'card_demo' => 'Tarjeta (pago demo)'] as $value => $label)
                            <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-zinc-200 p-4 hover:border-blue-400 dark:border-zinc-700"><input type="radio" name="payment_method" value="{{ $value }}" class="mt-1" @checked(old('payment_method', 'bank_transfer') === $value)><span><strong>{{ $label }}</strong><small class="mt-1 block text-zinc-500">{{ $value === 'card_demo' ? 'Simula una aprobación inmediata. No procesa dinero real; incluye impuestos e intereses.' : ($value === 'cash' ? 'Pago coordinado directamente con WepiComp.' : 'Requiere cargar el comprobante para revisión.') }}</small></span></label>
                        @endforeach
                        <div class="rounded-xl border border-dashed border-zinc-300 p-4 text-sm text-zinc-500"><strong>PayPal Sandbox</strong><br>El precio incluirá impuestos e intereses. Se habilitará al configurar la captura segura desde Laravel.</div>
                    </div>

                    <div id="bank-details" class="mt-5 rounded-xl border border-blue-200 bg-blue-50 p-5 text-sm text-blue-950">
                        <p class="font-bold text-red-700">CUENTAS FICTICIAS PARA DEMOSTRACIÓN — NO TRANSFERIR DINERO REAL</p>
                        <div class="mt-3 grid gap-3 sm:grid-cols-2">
                            @foreach(config('company.demo_bank_accounts') as $account)
                                <div class="rounded-lg bg-white p-3"><strong>{{ $account['bank'] }}</strong><br>{{ $account['type'] }}<br><span class="font-mono">{{ $account['number'] }}</span></div>
                            @endforeach
                        </div>
                        <dl class="mt-4 grid gap-1"><div><strong>Titular:</strong> {{ config('company.bank_holder') }}</div><div><strong>RUC:</strong> {{ config('company.ruc') }}</div><div><strong>Correo:</strong> {{ config('company.email') }}</div><div><strong>Celular:</strong> {{ config('company.phone_display') }}</div></dl>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2"><flux:input name="payment_reference" label="Número de comprobante (opcional)" :value="old('payment_reference')" /><div><label for="receipt" class="mb-2 block text-sm font-medium">Comprobante (JPG, PNG o PDF)</label><input id="receipt" name="receipt" type="file" accept="image/jpeg,image/png,application/pdf" class="block w-full rounded-lg border border-blue-200 bg-white p-2 text-sm"><p class="mt-1 text-xs text-blue-800">Tamaño máximo: 5 MB.</p></div></div>
                    </div>

                    <div class="mt-5"><flux:input name="promotion_code" label="Cupón de envío (opcional)" :value="old('promotion_code')" placeholder="ENVIOGRATIS" /></div>
                    <label class="mt-5 flex items-start gap-3 text-sm"><input type="checkbox" name="terms" value="1" class="mt-1" @checked(old('terms')) required><span>Acepto que este es un prototipo académico, que los datos serán usados para gestionar el pedido y que los números bancarios mostrados son ficticios.</span></label>
                </section>

                <div class="flex justify-end gap-3"><flux:button :href="route('cart.index')" variant="ghost">Volver al carrito</flux:button><flux:button type="submit" variant="primary">Registrar pedido</flux:button></div>
            </form>

            <aside class="h-fit rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900 lg:sticky lg:top-5">
                <h2 class="font-semibold">Resumen del pedido</h2>
                <div class="mt-4 space-y-3">@foreach ($items as $item)<div class="flex justify-between gap-4 text-sm"><span class="text-zinc-600 dark:text-zinc-300">{{ $item->cart_quantity }} × {{ $item->nombre }}</span><span class="font-medium">${{ number_format($item->cart_line_total, 2) }}</span></div>@endforeach</div>
                <dl class="mt-5 space-y-2 border-t border-zinc-200 pt-5 text-sm"><div class="flex justify-between"><dt>Productos en efectivo</dt><dd>${{ number_format($subtotal, 2) }}</dd></div><div class="flex justify-between"><dt>Impuestos e intereses</dt><dd>${{ number_format($subtotal * 0.17, 2) }}</dd></div><div class="flex justify-between"><dt>Envío Tramaco{{ $shippingWithMonitor ? ' con monitor' : '' }}</dt><dd>${{ number_format($shippingStandard, 2) }}</dd></div></dl>
                <div class="mt-5 rounded-xl bg-zinc-50 p-4 dark:bg-zinc-800"><p class="text-sm text-zinc-500">Total efectivo/transferencia</p><p class="text-2xl font-bold text-blue-600">${{ number_format($subtotal + $shippingStandard, 2) }}</p><p class="mt-3 text-sm text-zinc-500">Total tarjeta/PayPal</p><p class="text-xl font-semibold">${{ number_format($subtotal * 1.17 + $shippingStandard, 2) }}</p></div>
            </aside>
        </div>
    </div>
    <script>
        const paymentInputs = document.querySelectorAll('input[name="payment_method"]');
        const bankDetails = document.getElementById('bank-details');
        const receipt = document.getElementById('receipt');
        const syncPaymentFields = () => {
            const selected = document.querySelector('input[name="payment_method"]:checked')?.value;
            bankDetails.hidden = selected !== 'bank_transfer';
            receipt.required = selected === 'bank_transfer';
        };
        paymentInputs.forEach(input => input.addEventListener('change', syncPaymentFields));
        syncPaymentFields();
    </script>
</x-layouts::app>
