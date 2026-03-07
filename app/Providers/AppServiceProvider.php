<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\GroupMenuAccess;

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
        // Share menu data with all views
        View::composer('*', function ($view) {
            $menus = [];

            if (auth()->check()) {
                $user = auth()->user();

                $accessibleCodes = GroupMenuAccess::where('group_id', $user->group_id)
                    ->where('can_read', true)
                    ->pluck('menu_code')
                    ->toArray();

                foreach (config('menu.main_menu', []) as $item) {
                    if (!in_array($item['code'], $accessibleCodes)) {
                        continue;
                    }

                    if (is_array($item['sub_menu'])) {
                        $children = array_values(array_filter(
                            $item['sub_menu'],
                            fn($child) => in_array($child['code'], $accessibleCodes)
                        ));
                        $item['sub_menu'] = $children ?: '#';
                    }

                    $menus[] = $item;
                }
            }

            $view->with('userMenus', $menus);
        });
    }
}
