<?php

namespace App\Providers;

use App\Helpers\SettingsHelper;
use App\Observers\ContactObserver;
use App\Observers\ContactReplyObserver;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\URL;
use View;
use Illuminate\Support\Facades\Cache;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

//        ContactReply::observe(ContactReplyObserver::class);
//        Contact::observe(ContactObserver::class);

//        $path = storage_path();
//        if (\File::isDirectory($path)) {
//            \File::chmod($path, 0755, true);
//        }

        $path = storage_path();
        if (is_dir($path)) {
            chmod($path, 0755);
            // Apply chmod recursively
            $files = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS),
                \RecursiveIteratorIterator::CHILD_FIRST
            );
            foreach ($files as $file) {
                chmod($file, 0755);
            }
        }


        Paginator::useBootstrapFive();
        Schema::defaultStringLength(191);


        Collection::macro('paginate', function ($perPage, $page = null, $pageName = 'page') {
            $page = $page ?: LengthAwarePaginator::resolveCurrentPage($pageName);
            return new LengthAwarePaginator(
                $this->forPage($page, $perPage), // $items
                $this->count(),                  // $total
                $perPage,
                $page,
                [                                // $options
                    'path' => LengthAwarePaginator::resolveCurrentPath(),
                    'pageName' => $pageName,
                ]
            );
        });

    }
}
