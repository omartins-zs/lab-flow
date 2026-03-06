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
        // Guess factory names for Domain Models dynamically (Mapping to Database\Factories)
        \Illuminate\Database\Eloquent\Factories\Factory::guessFactoryNamesUsing(function (string $modelName) {
            $class = class_basename($modelName);
            return 'Database\\Factories\\' . $class . 'Factory';
        });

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
