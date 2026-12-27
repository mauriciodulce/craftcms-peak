<?php

namespace App\Providers;

use App\Fields\PrefixedText;
use App\View\Composers\LayoutComposer;
use CraftCms\Cms\Field\FieldTypes;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use MauricioDulce\PeakSeo\Handlers\ErrorPage;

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

        View::composer(['components.layout.*', 'components.navigation.*', 'craftcms-peak-seo::*'], LayoutComposer::class);

        ErrorPage::handle404AsEntry();
    }
}
