<?php

namespace App\Providers;

use Illuminate\Database\Connection;
use Illuminate\Database\PostgresConnection;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Laravel's base Connection::prepareBindings() casts PHP booleans to
        // (int) 1/0 for every driver. MySQL/SQLite accept that; Postgres has a
        // real boolean type and rejects an integer parameter for a boolean
        // column ("column is of type boolean but expression is of type
        // integer"). Send booleans as 'true'/'false' text instead, which
        // Postgres does accept via implicit cast.
        Connection::resolverFor('pgsql', function ($connection, $database, $prefix, $config) {
            return new class($connection, $database, $prefix, $config) extends PostgresConnection
            {
                public function prepareBindings(array $bindings): array
                {
                    $grammar = $this->getQueryGrammar();

                    foreach ($bindings as $key => $value) {
                        if (is_bool($value)) {
                            $bindings[$key] = $value ? 'true' : 'false';
                        } elseif ($value instanceof \DateTimeInterface) {
                            $bindings[$key] = $value->format($grammar->getDateFormat());
                        }
                    }

                    return $bindings;
                }
            };
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
