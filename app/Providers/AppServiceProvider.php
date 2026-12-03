<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as BladeView;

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
        Paginator::useBootstrapFive();

        Gate::define('access-admin', fn (User $user): bool => $user->role === 'admin');

        View::composer('layouts.public', function (BladeView $view): void {
            $navCategories = Schema::hasTable('categories')
                ? Category::orderBy('name')->get()
                : collect();

            $view->with('navCategories', $navCategories);
        });

        View::composer('layouts.admin', function (BladeView $view): void {
            $adminTrashCount = Schema::hasTable('posts')
                ? Post::onlyTrashed()->count()
                : 0;

            $view->with('adminTrashCount', $adminTrashCount);
        });
    }
}
