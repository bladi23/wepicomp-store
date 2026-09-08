<x-layouts::app title="Empleados">
    <div class="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-6">
        <div>
            <p class="text-sm font-medium text-blue-600 dark:text-blue-400">Administración</p>
            <h1 class="mt-1 text-2xl font-semibold text-zinc-950 dark:text-white">Empleados y accesos</h1>
            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Crea cuentas, bloquea accesos y audita la actividad.</p>
        </div>

        @if (session('status'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950 dark:text-emerald-200">
                {{ session('status') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-900 dark:bg-red-950 dark:text-red-200">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="grid items-start gap-6 xl:grid-cols-[360px_1fr]">
            <section class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <h2 class="font-semibold text-zinc-950 dark:text-white">Nuevo empleado</h2>
                <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Recibirá un enlace para crear su contraseña.</p>

                <form method="POST" action="{{ route('employees.store') }}" class="mt-5 space-y-4">
                    @csrf
                    <flux:input name="employee_code" label="Código (opcional)" :value="old('employee_code')" placeholder="EMP-001" />
                    <flux:input name="name" label="Nombre completo" :value="old('name')" required />
                    <flux:input name="email" label="Correo electrónico" type="email" :value="old('email')" required />
                    <flux:select name="role" label="Rol" required>
                        <flux:select.option value="employee" :selected="old('role') === 'employee'">Empleado</flux:select.option>
                        <flux:select.option value="admin" :selected="old('role') === 'admin'">Administrador</flux:select.option>
                    </flux:select>
                    <flux:button type="submit" variant="primary" class="w-full">Crear empleado</flux:button>
                </form>
            </section>

            <section class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <div class="border-b border-zinc-200 px-5 py-4 dark:border-zinc-700">
                    <h2 class="font-semibold text-zinc-950 dark:text-white">Equipo</h2>
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $employees->total() }} cuentas registradas</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-zinc-50 text-xs uppercase tracking-wide text-zinc-500 dark:bg-zinc-800/60 dark:text-zinc-400">
                            <tr>
                                <th class="px-5 py-3">Empleado</th>
                                <th class="px-5 py-3">Estado</th>
                                <th class="px-5 py-3">Último acceso</th>
                                <th class="px-5 py-3 text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                            @foreach ($employees as $employee)
                                <tr>
                                    <td class="px-5 py-4">
                                        <div class="font-medium text-zinc-900 dark:text-white">{{ $employee->name }}</div>
                                        <div class="text-xs text-zinc-500">{{ $employee->employee_code ? $employee->employee_code.' · ' : '' }}{{ $employee->email }}</div>
                                        <div class="mt-1 text-xs text-blue-600 dark:text-blue-400">
                                            {{ $employee->isAdmin() ? 'Administrador' : ($employee->isEmployee() ? 'Empleado' : 'Cliente') }}
                                        </div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span @class([
                                            'inline-flex rounded-full px-2.5 py-1 text-xs font-medium',
                                            'bg-emerald-100 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' => $employee->is_active,
                                            'bg-red-100 text-red-700 dark:bg-red-950 dark:text-red-300' => ! $employee->is_active,
                                        ])>{{ $employee->is_active ? 'Activa' : 'Bloqueada' }}</span>
                                    </td>
                                    <td class="px-5 py-4 text-zinc-600 dark:text-zinc-300">
                                        {{ $employee->last_login_at?->format('d/m/Y H:i') ?? 'Nunca' }}
                                        @if ($employee->last_login_ip)<div class="font-mono text-xs text-zinc-500">{{ $employee->last_login_ip }}</div>@endif
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex justify-end gap-2">
                                            <form method="POST" action="{{ route('employees.password-reset', $employee) }}">
                                                @csrf
                                                <flux:button type="submit" size="sm" variant="ghost">Restablecer clave</flux:button>
                                            </form>
                                            @unless ($employee->is(auth()->user()))
                                                <form method="POST" action="{{ route('employees.status', $employee) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="is_active" value="{{ $employee->is_active ? 0 : 1 }}">
                                                    <flux:button type="submit" size="sm" :variant="$employee->is_active ? 'danger' : 'primary'">
                                                        {{ $employee->is_active ? 'Bloquear' : 'Activar' }}
                                                    </flux:button>
                                                </form>
                                            @endunless
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="border-t border-zinc-200 px-5 py-4 dark:border-zinc-700">{{ $employees->links() }}</div>
            </section>
        </div>

        <section class="overflow-hidden rounded-2xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <div class="border-b border-zinc-200 px-5 py-4 dark:border-zinc-700">
                <h2 class="font-semibold text-zinc-950 dark:text-white">Bitácora de accesos</h2>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Inicios, cierres e intentos fallidos.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-50 text-xs uppercase tracking-wide text-zinc-500 dark:bg-zinc-800/60 dark:text-zinc-400">
                        <tr><th class="px-5 py-3">Usuario</th><th class="px-5 py-3">Evento</th><th class="px-5 py-3">Fecha</th><th class="px-5 py-3">IP</th><th class="px-5 py-3">Dispositivo</th></tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @forelse ($accessLogs as $access)
                            <tr>
                                <td class="px-5 py-4"><div class="font-medium text-zinc-900 dark:text-white">{{ $access->user?->name ?? 'Cuenta no identificada' }}</div><div class="text-xs text-zinc-500">{{ $access->email }}</div></td>
                                <td class="px-5 py-4">{{ ['login' => 'Inicio', 'logout' => 'Cierre', 'failed' => 'Fallido'][$access->event] ?? $access->event }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-zinc-600 dark:text-zinc-300">{{ $access->occurred_at->format('d/m/Y H:i:s') }}</td>
                                <td class="px-5 py-4 font-mono text-xs text-zinc-500">{{ $access->ip_address ?? '—' }}</td>
                                <td class="max-w-xs truncate px-5 py-4 text-xs text-zinc-500" title="{{ $access->user_agent }}">{{ $access->user_agent ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-10 text-center text-zinc-500">No hay eventos registrados.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-zinc-200 px-5 py-4 dark:border-zinc-700">{{ $accessLogs->links() }}</div>
        </section>
    </div>
</x-layouts::app>
