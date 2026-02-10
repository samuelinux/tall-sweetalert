<?php
 
namespace SamuelPereiraMachado\TallSweetalert;
 
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Livewire\Component;
use SamuelPereiraMachado\TallSweetalert\Http\Controllers\AssetController;
use SamuelPereiraMachado\TallSweetalert\Http\Middleware\InjectAssets;
 
class TallSweetalertServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->registerRoutes();
        $this->registerMiddleware();
        $this->registerMacros();
    }
 
    protected function registerRoutes()
    {
        Route::middleware([])->group(function () {
            Route::get('/tall-sweetalert/js', [AssetController::class, 'js'])
                ->name('tall-sweetalert.js');
        });
    }
 
    protected function registerMiddleware()
    {
        /** @var Kernel $kernel */
        $kernel = $this->app->make(Kernel::class);
        $kernel->pushMiddleware(InjectAssets::class);
    }
 
    protected function registerMacros()
    {
        if (! class_exists(Component::class)) {
            return;
        }

        Component::macro('alert', function (
            string $title,
            string $message = '',
            string $type = 'info',
            array $options = []
        ) {
            $this->dispatch('tall-alert:alert', [
                'title'   => $title,
                'message' => $message,
                'type'    => $type,
                'options' => $options,
            ]);
        });

        Component::macro('confirm', function (
            string $title,
            array $action,
            string $message = '',
            string $type = 'question',
            array $options = []
        ) {
            $this->dispatch('tall-alert:confirm', [
                'title'       => $title,
                'message'     => $message,
                'type'        => $type,
                'action'      => $action,
                'options'     => $options,
                'componentId' => $this->getId(),
            ]);
        });
    }
 
    public function register()
    {
        //
    }
}
