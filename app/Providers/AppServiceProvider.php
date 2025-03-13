<?php

namespace App\Providers;

use App\Helpers\SettingsHelper;
use App\Models\Contact;
use App\Models\ContactReply;
use App\Models\Creator;
use App\Models\Page;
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

        ContactReply::observe(ContactReplyObserver::class);
        Contact::observe(ContactObserver::class);

        $path = storage_path();
        if (\File::isDirectory($path)) {
            exec("chmod -R 0755 {$path}");
        }
        View::share('staticPages', Page::where('home', true)->get());
        Paginator::useBootstrapFive();
        Schema::defaultStringLength(191);
        try {
            $settings = (new SettingsHelper)->getAllSettings();
            $pendingCreators = User::whereHas('creator', function ($query) {
                $query->whereIn('step', ['2']);
            })->where('type', 'creator')->count();
            ViewAlias::share('settings', $settings);
            View::share('pendingCreators', $pendingCreators);
        } catch (\Exception $e) {
        }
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
