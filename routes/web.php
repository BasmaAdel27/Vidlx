<?php
# Backend Controllers
use App\Http\Controllers\Backend\BackendAdminController;
use App\Http\Controllers\Backend\BackendAnnouncementController;
use App\Http\Controllers\Backend\BackendArticleCommentController;
use App\Http\Controllers\Backend\BackendArticleController;
use App\Http\Controllers\Backend\BackendBuilderController;
use App\Http\Controllers\Backend\BackendCategoryController;
use App\Http\Controllers\Backend\BackendCityController;
use App\Http\Controllers\Backend\BackendClientController;
use App\Http\Controllers\Backend\BackendContactController;
use App\Http\Controllers\Backend\BackendContactReplyController;
use App\Http\Controllers\Backend\BackendCountryController;
use App\Http\Controllers\Backend\BackendCreatorController;
use App\Http\Controllers\Backend\BackendFaqController;
use App\Http\Controllers\Backend\BackendFileController;
use App\Http\Controllers\Backend\BackendFilmingLocationController;
use App\Http\Controllers\Backend\BackendGalleryController;
use App\Http\Controllers\Backend\BackendGiftController;
use App\Http\Controllers\Backend\BackendHelperController;
use App\Http\Controllers\Backend\BackendMenuController;
use App\Http\Controllers\Backend\BackendMenuLinkController;
use App\Http\Controllers\Backend\BackendNotificationsController;
use App\Http\Controllers\Backend\BackendOrderController;
use App\Http\Controllers\Backend\BackendPageController;
use App\Http\Controllers\Backend\BackendProfileController;
use App\Http\Controllers\Backend\BackendRedirectionController;
use App\Http\Controllers\Backend\BackendRoleController;
use App\Http\Controllers\Backend\BackendServiceController;
use App\Http\Controllers\Backend\BackendSettingController;
use App\Http\Controllers\Backend\BackendSiteMapController;
use App\Http\Controllers\Backend\BackendTagController;
use App\Http\Controllers\Backend\BackendTrafficsController;
use App\Http\Controllers\Backend\BackendUserController;
use App\Http\Controllers\Backend\BackendUserRoleController;
use App\Http\Controllers\Backend\BackendVideoController;
use App\Http\Controllers\Backend\BackendWalletController;
use App\Http\Controllers\Backend\BackendWithdrawalRequestController;
use App\Http\Controllers\Backend\BackendWithdrawRequestUserController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\FrontendProfileController;
use App\Http\Controllers\Site\AuthController;
use App\Http\Controllers\Site\BlogController;
use App\Http\Controllers\Site\CreatorController;
use App\Http\Controllers\Site\OrderController;
use App\Http\Controllers\Site\PasswordResetController;
use App\Http\Controllers\Site\PaymentController;
use App\Http\Controllers\Site\WalletController;
use App\Mail\TestMail;
use App\Services\WhatsappService;
use Illuminate\Support\Facades\Route;

# Frontend Controllers

Auth::routes(['register' => false]);
Route::get('/', [FrontController::class, 'index'])->name('home');


// Routes

//site
Route::middleware('guest')->group(function () {
    Route::get('/register_page', [AuthController::class, 'registerType'])->name('register-type');
    Route::get('/register/user', [AuthController::class, 'showRegisterUser'])->name('register-user');
    Route::get('/register/creator', [AuthController::class, 'showRegisterCreator'])->name('register-creator');
    Route::get('/user-register', function () {
        return redirect()->route('show.login'); // Redirect to the registration page
    });
    Route::post('/user-register', [AuthController::class, 'UserRegister'])->name('user.register');
    Route::get('/verification-code', [AuthController::class, 'verificationCode'])->name('verification-code');
    Route::get('/check-otp', [AuthController::class, 'checkOtp'])->name('check.otp');
    Route::get('/resend-otp', [AuthController::class, 'ResendOtp'])->name('resend.otp');
    Route::get('/login-page', [AuthController::class, 'showLogin'])->name('show.login');
    Route::post('/login-site', [AuthController::class, 'login'])->name('check.login');
    Route::get('/register-additional', [AuthController::class, 'additionalRegister'])->name('register-additional');
    Route::post('/creator-register-step1', [AuthController::class, 'CreatorRegister'])->name('creator-register-step1');
    Route::post('/creator-register-step2', [AuthController::class, 'uploadCreatorVideo'])->name('creator-register-step2');
    Route::get('/creator-register-step2', function () {
        return redirect()->route('show.login'); // Redirect to the registration page
    });
    Route::post('/creator-register/updateVideo', [AuthController::class, 'updateVideo'])->name('creator.updateVideo');
    Route::post('/edit/email/{user}', [AuthController::class, 'editEmail'])->name('edit.email');

});
Route::get('/site/faqs', [FrontController::class, 'faqs'])->name('site.faqs');
Route::get('/site/blogs', [BlogController::class, 'index'])->name('blog.index');
Route::get('/site/blog/{id}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/logout-site', [AuthController::class, 'logout'])->name('logout-site');
//reset password in site
Route::prefix('site')->name('site.')->group(function () {
    Route::get('password/reset', [PasswordResetController::class, 'showResetRequestForm'])->name('password.request');
    Route::post('password/otp', [PasswordResetController::class, 'sendOtp'])->name('password.otp');
    Route::get('password/reset/verify', [PasswordResetController::class, 'showVerifyOtpForm'])->name('password.verify');
    Route::get('password/check/otp', [PasswordResetController::class, 'checkOtp'])->name('password.checkOtp');
    Route::get('password/resend/otp', [PasswordResetController::class, 'ResendOtp'])->name('password.resendOtp');
    Route::get('password/change', [PasswordResetController::class, 'showChangePassword'])->name('password.change');
    Route::post('password/reset', [PasswordResetController::class, 'resetPassword'])->name('password.update');
});

Route::get('creator/profile/{creator}', [CreatorController::class, 'show'])->name('creator.profile');
Route::get('page/{slug}', [FrontController::class, 'static_page'])->name('page.show');
Route::get('/search-creator', [FrontController::class, 'searchCreator'])->name('creator.search');
Route::get('/fetchCategoryData', [FrontController::class, 'fetchCategoryData'])->name('fetchCategoryData');
Route::middleware(['auth'])->group(function () {
    Route::get('/show/profile/{id}', [FrontController::class, 'showProfile'])->name('show.profile');
    Route::post('/edit/profile', [FrontController::class, 'editProfile'])->name('edit.profile');
    Route::post('/user/change-password', [FrontController::class, 'changePassword'])->name('user.password.change');
    Route::post('/send/gift', [CreatorController::class, 'sendGift'])->name('send.gift');
    Route::get('/order/{creator}', [OrderController::class, 'orderPage'])->name('order.page');
    Route::post('/store/order', [OrderController::class, 'storeOrder'])->name('store.order');
    Route::get('/all-orders', [OrderController::class, 'allOrders'])->name('get.allOrders');
    Route::get('/decline-order/{order_id}', [OrderController::class, 'declineOrder'])->name('decline.order');
    Route::get('/order-details/{order_id}', [OrderController::class, 'showOrder'])->name('details.order');
    Route::get('site/user/notifications', [FrontController::class, 'getNotifications'])->name('all.notifications');
    Route::get('/creator/new-orders', [CreatorController::class, 'newOrders'])->name('creator.newOrders');
    Route::get('/creator/decline-order/{order_id}', [CreatorController::class, 'declineOrder'])->name('creator.decline_order');
    Route::get('/creator/accept-order/{order_id}', [CreatorController::class, 'acceptOrder'])->name('creator.accept_order');
    Route::get('/payment', [PaymentController::class, 'showPaymentForm'])->name('payment');
    Route::post('/payment/process', [PaymentController::class, 'processPayment']);
    Route::post('/payment/update-order-status', [PaymentController::class, 'updateOrderStatus']);
    Route::post('/order/delete', [PaymentController::class, 'deleteOrder']);
    //user wallet
    Route::get('/my-wallet', [WalletController::class, 'index'])->name('user.wallet');
    Route::get('/deposit/payment', [WalletController::class, 'showPayment'])->name('deposit.payment');
    Route::post('/deposit/payment/process', [WalletController::class, 'processPaymentDeposit']);
    Route::post('/deposit/payment/update-status', [WalletController::class, 'updateDepositStatus']);

    //user withdraw request

    Route::post('withdraw/bank-account', [WalletController::class, 'withdrawRequestUser'])->name('withdraw.bankAccount');
    Route::post('withdraw/spaceRemit', [WalletController::class, 'withdrawRequestUser'])->name('withdraw.spaceRemit');
    Route::post('withdraw/cryptocurrencies', [WalletController::class, 'withdrawRequestUser'])->name('withdraw.cryptocurrencies');

    //pay by wallet
    Route::get('/show-wallet', [OrderController::class, 'showWallet'])->name('show.wallet');
    Route::post('/pay-by-wallet/{order}', [OrderController::class, 'payByWallet'])->name('pay_by_wallet');

    //accept video
    Route::get('/accept-video/{order_id}', [OrderController::class, 'AcceptVideo'])->name('accept.video');
    Route::post('/modification-video/{order_id}', [OrderController::class, 'modificationVideo'])->name('modification.video');


    // favorites
    Route::get('toggle-favorite/{creator}', [FrontController::class, 'toggleFavorite'])->name('toggle.favorite');
    Route::get('list-favorites', [FrontController::class, 'listFavorites'])->name('list.favorites');
});


Route::prefix('dashboard')->middleware(['auth', 'ActiveAccount', 'verified'])->name('user.')->group(function () {
    Route::get('/', [FrontendProfileController::class, 'dashboard'])->name('dashboard');
    Route::get('/support', [FrontendProfileController::class, 'support'])->name('support');
    Route::get('/support/create-ticket', [FrontendProfileController::class, 'create_ticket'])->name('create-ticket');
    Route::post('/support/create-ticket', [FrontendProfileController::class, 'store_ticket'])->name('store-ticket');
    Route::get('/support/{ticket}', [FrontendProfileController::class, 'ticket'])->name('ticket');
    Route::post('/support/{ticket}/reply', [FrontendProfileController::class, 'reply_ticket'])->name('reply-ticket');
    Route::get('/notifications', [FrontendProfileController::class, 'notifications'])->name('notifications');
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/settings', [FrontendProfileController::class, 'profile_edit'])->name('edit');
        Route::put('/update', [FrontendProfileController::class, 'profile_update'])->name('update');
        Route::put('/update-password', [FrontendProfileController::class, 'profile_update_password'])->name('update-password');
        Route::put('/update-email', [FrontendProfileController::class, 'profile_update_email'])->name('update-email');
    });
});


#Route::get('/test',[BackendTestController::class,'test']);
Route::get('admin/get-cities/{country_id}', [BackendCreatorController::class, 'getCities'])->name('admin.get.cities');

Route::prefix('admin')->middleware(['auth', 'IsAdmin', 'ActiveAccount'])->name('admin.')->group(function () {

    Route::get('/', [BackendAdminController::class, 'index'])->name('index');
    Route::middleware('auth')->group(function () {
        Route::resource('announcements', BackendAnnouncementController::class);
        Route::resource('files', BackendFileController::class);
        Route::post('contacts/resolve', [BackendContactController::class, 'resolve'])->name('contacts.resolve');
        Route::resource('contacts', BackendContactController::class);
        Route::resource('menus', BackendMenuController::class);
        Route::get('users/{user}/access', [BackendUserController::class, 'access'])->name('users.access');
        Route::resource('users', BackendUserController::class);
        Route::resource('roles', BackendRoleController::class);
        Route::get('user-roles/{user}', [BackendUserRoleController::class, 'index'])->name('users.roles.index');
        Route::put('user-roles/{user}', [BackendUserRoleController::class, 'update'])->name('users.roles.update');
        Route::resource('articles', BackendArticleController::class);
//        Route::post('article-comments/change_status', [BackendArticleCommentController::class, 'change_status'])->name('article-comments.change_status');
//        Route::resource('article-comments', BackendArticleCommentController::class);
        Route::get('pages/{page}/builder', [BackendPageController::class, 'builder_edit'])->name('pages.builder-edit');
        Route::post('pages/{page}/builder', [BackendPageController::class, 'builder_update'])->name('pages.builder-update');
        Route::resource('pages', BackendPageController::class);
        Route::resource('builders', BackendBuilderController::class);
        Route::resource('tags', BackendTagController::class);
        Route::resource('contact-replies', BackendContactReplyController::class);
        Route::post('faqs/order', [BackendFaqController::class, 'order'])->name('faqs.order');
        Route::resource('faqs', BackendFaqController::class);
        Route::post('menu-links/get-type', [BackendMenuLinkController::class, 'getType'])->name('menu-links.get-type');
        Route::post('menu-links/order', [BackendMenuLinkController::class, 'order'])->name('menu-links.order');
        Route::resource('menu-links', BackendMenuLinkController::class);
        Route::resource('redirections', BackendRedirectionController::class);
        Route::get('traffics', [BackendTrafficsController::class, 'index'])->name('traffics.index');
        Route::get('traffics/logs', [BackendTrafficsController::class, 'logs'])->name('traffics.logs');
        Route::get('error-reports', [BackendTrafficsController::class, 'error_reports'])->name('traffics.error-reports');
        Route::get('error-reports/{report}', [BackendTrafficsController::class, 'error_report'])->name('traffics.error-report');

        Route::prefix('settings')->name('settings.')->group(function () {
            Route::get('/', [BackendSettingController::class, 'index'])->name('index');
            Route::put('/update', [BackendSettingController::class, 'update'])->name('update');
        });


        // creators
        Route::resource('creators', BackendCreatorController::class);
        Route::post('creators/change_status', [BackendCreatorController::class, 'changeStatus'])->name('creators.change_status');
        Route::get('admin/creators/Acceptance', [BackendCreatorController::class, 'creatorsAcceptance'])->name('creators.acceptance');
        Route::get('admin/creators/uncompleted', [BackendCreatorController::class, 'creatorsUncompleted'])->name('creators.uncompleted');
        Route::post('/admin/creators/reject/{creator_id}', [BackendCreatorController::class, 'rejectCreator'])->name('creators.reject');
        Route::post('/admin/creators/accept/{creator_id}', [BackendCreatorController::class, 'acceptCreator'])->name('creators.accept');
        Route::post('creators/hide_socialMedia', [BackendCreatorController::class, 'hideSocialMedia'])->name('creators.hide_socialMedia');
        Route::get('admin/creators/videos', [BackendCreatorController::class, 'allVideos'])->name('creators.videos');
        Route::get('admin/creators/show_videos/{creator_id}', [BackendCreatorController::class, 'showAllVideos'])->name('creators.show-videos');
        Route::delete('admin/creators/videos/delete/{creator}/{video}', [BackendCreatorController::class, 'deleteVideo'])->name('creators.videos.delete');
        Route::delete('admin/orders/videos/delete/{order_video}/{video}', [BackendCreatorController::class, 'deleteOrderVideo'])->name('orders.videos.delete');
        Route::post('/creators/{creator}/change-step', [BackendCreatorController::class, 'changeStep'])
            ->name('creators.changeStep');
        //clients
        Route::resource('clients', BackendClientController::class);
        Route::post('/clients/{client}/change-type', [BackendClientController::class, 'changeType'])
            ->name('clients.changeType');

        //countries
        Route::resource('countries', BackendCountryController::class);
        Route::resource('cities', BackendCityController::class)->only(['edit', 'update', 'destroy', 'store']);
        Route::get('admin/cities/create/{country_id}', [BackendCityController::class, 'create'])->name('cities.create');

        //withdrawal requests for admin
        Route::resource('withdrawal_requests', BackendWithdrawalRequestController::class)->only(['destroy', 'index']);
        Route::post('withdrawal/accept/{id}', [BackendWithdrawalRequestController::class, 'accept'])->name('withdrawal.accept');
        Route::post('withdrawal/decline/{id}', [BackendWithdrawalRequestController::class, 'decline'])->name('withdrawal.decline');

        //creators wallet in admin
        Route::resource('creator_wallets', BackendWalletController::class)->only(['index']);
        //categories
        Route::resource('categories', BackendCategoryController::class)->except('show');
        Route::post('categories/change_status', [BackendCategoryController::class, 'changeStatus'])->name('categories.change_status');

        //our services
        Route::resource('services', BackendServiceController::class)->except('show');
        Route::post('services/change_status', [BackendServiceController::class, 'changeStatus'])->name('services.change_status');

        //filming locations
        Route::resource('filming_locations', BackendFilmingLocationController::class);
        Route::post('filming_locations/change_status', [BackendFilmingLocationController::class, 'changeStatus'])->name('filming_locations.change_status');


        //orders
        Route::middleware(['ExcludeRole:creator|editor'])->group(function () {
            Route::resource('orders', BackendOrderController::class)->except(['create', 'store', 'update', 'show']);
            Route::get('modify_orders',[BackendOrderController::class, 'modifyOrder'])->name('modify_orders');
            Route::get('accept_modifyOrder/{order_id}',[BackendOrderController::class, 'accept_modifyOrder'])->name('accept_modifyOrder');
            Route::get('decline_modifyOrder/{order_id}',[BackendOrderController::class, 'decline_modifyOrder'])->name('decline_modifyOrder');
        });
        Route::get('admin/orders/show/{order}', [BackendOrderController::class, 'show'])->name('orders.show');
        //gifts
        Route::resource('gifts', BackendGiftController::class)->except(['create', 'store', 'update', 'show']);

        //galleries for Vidlx
        Route::resource('galleries', BackendGalleryController::class);
        Route::post('gallery/change_status', [BackendGalleryController::class, 'changeStatus'])->name('gallery.change_status');

        //creators and editors dashboard
        Route::middleware(['Role:creator|editor'])->group(function () {
            Route::get('my_orders', [BackendOrderController::class, 'orders'])->name('orders.my_orders');
            Route::get('admin/orders/edit/{order}', [BackendOrderController::class, 'edit'])->name('orders.edits');
            Route::put('admin/orders/update/{order}', [BackendOrderController::class, 'update'])->name('orders.updates');
        });
        Route::middleware(['Role:creator'])->group(function () {
            Route::resource('videos', BackendVideoController::class);
            Route::get('creator/withdrawal_requests', [BackendCreatorController::class, 'withdrawal_requests'])->name('creator.withdrawal_requests');
            Route::post('withdrawal_balance', [BackendCreatorController::class, 'withdrawal_balance'])->name('creator.withdrawal_balance');
            Route::post('withdrawal_request/canceled/{id}', [BackendCreatorController::class, 'canceled_request'])->name('creator.canceled_request');
            Route::post('/admin/gifts/reject/{gift_id}', [BackendGiftController::class, 'rejectGift'])->name('gifts.reject');
            Route::post('/admin/gifts/accept/{gift_id}', [BackendGiftController::class, 'acceptGift'])->name('gifts.accept');

        });
        Route::middleware(['Role:editor'])->group(function () {
            Route::get('/creatorsVideos',[BackendVideoController::class, 'creatorsVideos'])->name('creatorsVideos');
            Route::put('/creatorVideo/update/{user_id}',[BackendVideoController::class, 'creatorVideoUpdate'])->name('creatorVideo.update');
        });
        //withdraw requests from users
        Route::get('withdrawal_requests_users', [BackendWithdrawRequestUserController::class, 'index'])->name('withdrawal_requests_users.index');
        Route::get('withdrawal_requests_users/{id}', [BackendWithdrawRequestUserController::class, 'show'])->name('withdrawal_requests_users.show');
        Route::delete('withdrawal_requests_users/{id}', [BackendWithdrawRequestUserController::class, 'destroy'])->name('withdrawal_requests_users.destroy');

        Route::post('withdrawal_requests_users/accept/{id}', [BackendWithdrawRequestUserController::class, 'accept'])->name('withdrawal_users.accept');
        Route::post('withdrawal_requests_users/decline/{id}', [BackendWithdrawRequestUserController::class, 'decline'])->name('withdrawal_users.decline');

    });
    Route::prefix('data')->name('data.')->group(function () {
        Route::post('/', [BackendHelperController::class, 'get_data'])->name('index');
        Route::post('/load', [BackendHelperController::class, 'load_data'])->name('load');
    });
    Route::prefix('upload')->name('upload.')->group(function () {
        Route::post('/image', [BackendHelperController::class, 'upload_image'])->name('image');
        Route::post('/file', [BackendHelperController::class, 'upload_file'])->name('file');
        Route::post('/remove-file', [BackendHelperController::class, 'remove_files'])->name('remove-file');
    });

    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [BackendProfileController::class, 'index'])->name('index');
        Route::get('/edit', [BackendProfileController::class, 'edit'])->name('edit');
        Route::put('/update', [BackendProfileController::class, 'update'])->name('update');
        Route::put('/update-password', [BackendProfileController::class, 'update_password'])->name('update-password');
        Route::put('/update-email', [BackendProfileController::class, 'update_email'])->name('update-email');
        Route::put('/update-social', [BackendProfileController::class, 'update_social'])->name('update-social');
    });

    Route::prefix('notifications')->name('notifications.')->group(callback: function () {
        Route::get('/', [BackendNotificationsController::class, 'index'])->name('index');
        Route::get('/ajax', [BackendNotificationsController::class, 'ajax'])->name('ajax');
        Route::post('/see', [BackendNotificationsController::class, 'see'])->name('see');
        Route::get('/create', [BackendNotificationsController::class, 'create'])->name('create');
        Route::post('/create', [BackendNotificationsController::class, 'store'])->name('store');
        Route::get('/addNotification', [BackendNotificationsController::class, 'addNotification'])->name('addNotification');
        Route::post('/storeNotification', [BackendNotificationsController::class, 'storeNotification'])->name('storeNotification');

    });
    Route::get('/admin/getCreators', [BackendNotificationsController::class, 'getCreators'])->name('getCreators');
    Route::get('/admin/getClients', [BackendNotificationsController::class, 'getClients'])->name('getClients');

});

//Route::get('/login/google/redirect', [LoginController::class, 'redirect_google']);
//Route::get('/login/google/callback', [LoginController::class, 'callback_google']);
//Route::get('/login/facebook/redirect', [LoginController::class, 'redirect_facebook']);
//Route::get('/login/facebook/callback', [LoginController::class, 'callback_facebook']);


Route::get('blocked', [BackendHelperController::class, 'blocked_user'])->name('blocked');
Route::get('robots.txt', [BackendHelperController::class, 'robots']);
Route::get('manifest.json', [BackendHelperController::class, 'manifest'])->name('manifest');
Route::get('sitemap.xml', [BackendSiteMapController::class, 'sitemap']);
Route::get('sitemaps/links', [BackendSiteMapController::class, 'custom_links']);
Route::get('sitemaps/{name}/{page}/sitemap.xml', [BackendSiteMapController::class, 'viewer']);


Route::view('contact', 'front.pages.contact')->name('contact');
//Route::get('page/{page}',[FrontController::class,'page'])->name('page.show');
Route::get('tag/{tag}', [FrontController::class, 'tag'])->name('tag.show');
Route::get('category/{category}', [FrontController::class, 'category'])->name('category.show');
//Route::get('article/{article}', [FrontController::class, 'article'])->name('article.show');
//Route::get('blog', [FrontController::class, 'blog'])->name('blog');
Route::post('contact', [FrontController::class, 'contact_post'])->name('contact-post');
Route::post('comment', [FrontController::class, 'comment_post'])->name('comment-post');


Route::get('test_email', function () {
    Mail::to('m.karem456@gmail.com')->send(new TestMail);
});

Route::get('test_whatsapp', function () {
    WhatsappService::sendMessage('201010529966', 'مرحبا بك في منصة فيدلكس');
});

Route::get('/clear-cache', function () {
    Artisan::call('optimize:clear');
    return "Cache cleared successfully!";
});
