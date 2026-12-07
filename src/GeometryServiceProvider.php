<?php

namespace Caoimhinjones\Geometry;

use Caoimhinjones\Geometry\Support\TypeMapper;
use geoPHP;
use Illuminate\Support\ServiceProvider;

/**
 * Class GeometryServiceProvider
 */
class GeometryServiceProvider extends ServiceProvider
{
    /**
     * Perform post-registration booting of services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton('geometry', function ($app) {
            return $app->make(Geometry::class, ['geometry' => new geoPHP, 'mapper' => new TypeMapper, 'app' => $app]);
        });
    }
}
