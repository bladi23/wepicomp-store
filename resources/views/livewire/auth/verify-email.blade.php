<x-layouts::auth title="Verificación de correo">
    <div class="mt-4 flex flex-col gap-6">
        <flux:text class="text-center">
            Confirma tu correo electrónico mediante el enlace que acabamos de generar.
        </flux:text>

        @if (session('status') == 'verification-link-sent')
            <flux:text class="text-center font-medium !dark:text-green-400 !text-green-600">
                Se generó un nuevo enlace de verificación para el correo registrado.
            </flux:text>
        @endif

        @if (config('wepicomp.local_email_verification') && ! app()->environment('production'))
            <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-center text-sm text-amber-900 dark:border-amber-900 dark:bg-amber-950 dark:text-amber-200">
                <p>Esta instalación utiliza correo local de demostración.</p>
                <form method="POST" action="{{ route('verification.local') }}" class="mt-3">
                    @csrf
                    <flux:button type="submit" variant="primary" class="w-full">
                        Verificar correo localmente
                    </flux:button>
                </form>
            </div>
        @endif

        <div class="flex flex-col items-center justify-between space-y-3">
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <flux:button type="submit" variant="primary" class="w-full">
                    Generar nuevamente el correo
                </flux:button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <flux:button variant="ghost" type="submit" class="text-sm cursor-pointer" data-test="logout-button">
                    Cerrar sesión
                </flux:button>
            </form>
        </div>
    </div>
</x-layouts::auth>
