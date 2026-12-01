<?php

namespace App\Providers;

use App\Domain\Club;
use App\Domain\Coach;
use App\Repositories\Contracts\MatchRepositoryInterface;
use App\Repositories\Contracts\PlayerRepositoryInterface;
use App\Repositories\Eloquent\EloquentMatchRepository;
use App\Repositories\Eloquent\EloquentPlayerRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PlayerRepositoryInterface::class, EloquentPlayerRepository::class);
        $this->app->bind(MatchRepositoryInterface::class, EloquentMatchRepository::class);

        // Klub fiktif (data dummy buatan sendiri)
        $this->app->singleton(Club::class, fn () => new Club(
            'Garuda FC',
            25,
            new Coach('Budi Santoso', 45, 12, 20_000_000),
        ));
    }

    public function boot(): void
    {
    }
}
