<x-layouts::app title="Resumen de accesos">
    <div class="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-6">
        <div>
            <p class="text-sm font-medium text-blue-600 dark:text-blue-400">{{ auth()->user()->isCustomer() ? 'Área del cliente' : 'Control de personal' }}</p>
            <h1 class="mt-1 text-2xl font-semibold text-zinc-950 dark:text-white">
                Hola, {{ auth()->user()->name }}
            </h1>
            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">
                {{ auth()->user()->isAdmin() ? 'Supervisa la actividad de acceso de tu equipo.' : 'Consulta la actividad reciente de tu cuenta.' }}
            </p>
        </div>

        @if (auth()->user()->isAdmin())
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">Empleados</p>
                    <p class="mt-2 text-3xl font-semibold text-zinc-950 dark:text-white">{{ $totalEmployees }}</p>
                </div>
                <div class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">Cuentas activas</p>
                    <p class="mt-2 text-3xl font-semibold text-emerald-600 dark:text-emerald-400">{{ $activeEmployees }}</p>
                </div>
                <div class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">Ingresos hoy</p>
                    <p class="mt-2 text-3xl font-semibold text-blue-600 dark:text-blue-400">{{ $loginsToday }}</p>
                </div>
                <div class="flex items-center rounded-2xl bg-blue-600 p-5 shadow-sm">
                    <a href="{{ route('employees.index') }}" class="text-sm font-semibold text-white">
                        Administrar empleados <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
        @else
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">Último ingreso</p>
                    <p class="mt-2 font-semibold text-zinc-950 dark:text-white">
                        {{ auth()->user()->last_login_at?->format('d/m/Y H:i') ?? 'Primer ingreso' }}
                    </p>
                </div>
                <div class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">Dirección IP</p>
                    <p class="mt-2 font-semibold text-zinc-950 dark:text-white">
                        {{ auth()->user()->last_login_ip ?? 'No registrada' }}
                    </p>
                </div>
            </div>
        @endif

        <div class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <div class="border-b border-zinc-200 px-5 py-4 dark:border-zinc-700">
                <h2 class="font-semibold text-zinc-950 dark:text-white">Actividad reciente</h2>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Últimos eventos de autenticación registrados.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-50 text-xs uppercase tracking-wide text-zinc-500 dark:bg-zinc-800/60 dark:text-zinc-400">
                        <tr>
                            @if (auth()->user()->isAdmin()) <th class="px-5 py-3">Empleado</th> @endif
                            <th class="px-5 py-3">Evento</th>
                            <th class="px-5 py-3">Fecha y hora</th>
                            <th class="px-5 py-3">IP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @forelse ($recentAccesses as $access)
                            <tr>
                                @if (auth()->user()->isAdmin())
                                    <td class="px-5 py-4 font-medium text-zinc-900 dark:text-white">{{ $access->user?->name ?? $access->email }}</td>
                                @endif
                                <td class="px-5 py-4">
                                    <span @class([
                                        'inline-flex rounded-full px-2.5 py-1 text-xs font-medium',
                                        'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' => $access->event === 'login',
                                        'bg-zinc-100 text-zinc-700 dark:bg-zinc-800 dark:text-zinc-300' => $access->event === 'logout',
                                        'bg-red-100 text-red-700 dark:bg-red-950 dark:text-red-300' => $access->event === 'failed',
                                    ])>
                                        {{ ['login' => 'Inicio de sesión', 'logout' => 'Cierre de sesión', 'failed' => 'Intento fallido'][$access->event] ?? $access->event }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-zinc-600 dark:text-zinc-300">{{ $access->occurred_at->format('d/m/Y H:i:s') }}</td>
                                <td class="px-5 py-4 font-mono text-xs text-zinc-500">{{ $access->ip_address ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-10 text-center text-zinc-500">Todavía no hay actividad registrada.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts::app>
