<?php

namespace App\Providers;

use App\Helpers\SettingsHelper;
use App\Models\Contact;
use App\Models\ContactReply;
use App\Models\Creator;
use App\Models\Page;
use App\Models\Setting;
use App\Models\User;
use App\Observers\ContactObserver;
use App\Observers\ContactReplyObserver;
use Illuminate\Support\Facades\View as ViewAlias;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\URL;
use View;
use App\Observers\MediaObserver;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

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

        $path = storage_path();
        if (\File::isDirectory($path)) {
            \File::chmod($path, 0755, true);
        }

        Paginator::useBootstrapFive();
        Schema::defaultStringLength(191);
        $this->app->singleton('settings', function () {
            return (new SettingsHelper)->getAllSettings();
        });
        View::share('settings', app('settings'));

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
