<?php

namespace App\Providers;

use App\Fields\PrefixedText;
use App\Listeners\GenerateFavicons;
use App\View\Composers\LayoutComposer;
use CraftCms\Cms\Element\Events\ElementSaved;
use CraftCms\Cms\Field\FieldTypes;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\View;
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
    public function boot(FieldTypes $fieldTypes): void
    {
        $fieldTypes->register(PrefixedText::class);

        View::composer(['components.layout.*', 'components.navigation.*', 'manifest'], LayoutComposer::class);

        Event::listen(ElementSaved::class, GenerateFavicons::class);
    }
}
