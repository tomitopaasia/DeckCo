<?php

namespace App\Providers;

use App\Support\ShortTempFilesystem;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton('files', fn () => new ShortTempFilesystem);
    }

    public function boot(): void
    {
        // Laraveli enda @csrf lisab peidetud väljale autocomplete="off", mis ei vasta HTML-i standardile.
        Blade::directive('csrf', fn () => '<input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">');
    }
}
