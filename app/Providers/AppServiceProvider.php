<?php

namespace App\Providers;

use App\Models\AccessLog;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->configureVerificationEmail();
        $this->recordAccessEvents();
    }

    /**
     * Configure the customer-facing verification message.
     */
    protected function configureVerificationEmail(): void
    {
        VerifyEmail::toMailUsing(function (object $notifiable, string $url): MailMessage {
            return (new MailMessage)
                ->subject('Confirma tu cuenta en WepiComp Store')
                ->greeting("¡Hola, {$notifiable->name}!")
                ->line('Gracias por registrarte en WepiComp Store.')
                ->line('Presiona el siguiente botón para confirmar tu correo electrónico y activar tu cuenta:')
                ->action('Verificar mi correo', $url)
                ->line('Este enlace caduca en 60 minutos. Si no creaste esta cuenta, puedes ignorar este mensaje.')
                ->salutation('Equipo WepiComp');
        });
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }

    protected function recordAccessEvents(): void
    {
        Event::listen(Login::class, function (Login $event): void {
            $event->user->forceFill([
                'last_login_at' => now(),
                'last_login_ip' => request()->ip(),
            ])->save();

            AccessLog::create([
                'user_id' => $event->user->getAuthIdentifier(),
                'email' => $event->user->email,
                'event' => 'login',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'occurred_at' => now(),
            ]);
        });

        Event::listen(Logout::class, function (Logout $event): void {
            if (! $event->user) {
                return;
            }

            AccessLog::create([
                'user_id' => $event->user->getAuthIdentifier(),
                'email' => $event->user->email,
                'event' => 'logout',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'occurred_at' => now(),
            ]);
        });

        Event::listen(Failed::class, function (Failed $event): void {
            AccessLog::create([
                'user_id' => $event->user?->getAuthIdentifier(),
                'email' => (string) ($event->credentials['email'] ?? ''),
                'event' => 'failed',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'occurred_at' => now(),
            ]);
        });
    }
}
