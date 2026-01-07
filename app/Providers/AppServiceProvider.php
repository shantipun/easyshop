<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
  use Illuminate\Support\Facades\View;
use App\Models\Category;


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
  

public function boot()
{
    // Make all categories available to all views
    // AppServiceProvider.php -> boot()
View::composer('*', function ($view) {
    $categories = \App\Models\Category::with('subcategories')->get();
    $view->with('categories', $categories);
});

}


}
