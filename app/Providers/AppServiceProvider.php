<?php

namespace App\Providers;

use App\Support\ShortTempFilesystem;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton('files', fn () => new ShortTempFilesystem);
    }

    public function boot(): void
    {
        //
    }
}
