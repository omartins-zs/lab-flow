<?php

declare(strict_types=1);

namespace App\Providers;

use App\Domain\Exames\Events\StatusExameAlterado;
use App\Domain\Exames\Listeners\NotificarMedicoConclusaoExame;
use App\Domain\Exames\Listeners\RegistrarHistoricoStatusExame;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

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
        // Registrar Events do Exame
        Event::listen(
            StatusExameAlterado::class,
            RegistrarHistoricoStatusExame::class
        );

        Event::listen(
            StatusExameAlterado::class,
            NotificarMedicoConclusaoExame::class
        );
    }
}
