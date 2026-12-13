<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\BlogAdminController;
use App\Http\Controllers\Admin\BlogCategoryController as AdminBlogCategoryController;
use App\Http\Controllers\Admin\BookingAdminController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DestinationController;
use App\Http\Controllers\Admin\EnquiryAdminController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\ReviewAdminController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SiteContentController;
use App\Http\Controllers\Admin\TourAdminController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Frontend\BlogController;
use App\Http\Controllers\Frontend\BookingController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\EnquiryController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ReviewController;
use App\Http\Controllers\Frontend\DestinationPageController;
use App\Http\Controllers\Frontend\TourController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public frontend (German-language beach tourism site)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/ueber-harry', [HomeController::class, 'about'])->name('about');
Route::get('/galerie', [HomeController::class, 'gallery'])->name('gallery');
Route::get('/sitemap.xml', [HomeController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [HomeController::class, 'robots'])->name('robots');
// IndexNow key file: proves to Bing/Yandex that this site sends the change notifications
Route::get('/{key}.txt', function (string $key) {
    abort_unless(hash_equals(\App\Support\Seo::indexNowKey(), $key), 404);

    return response($key, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
})->where('key', '[a-f0-9]{32}')->name('indexnow.key');

// Tanzania Safaris is served by a sister site to avoid duplicate content -
// mirrors the reference project's Route::redirect()->away() pattern.
Route::redirect('/tansania-safaris', 'https://safarimitharry.com', 301)->name('safaris.redirect');

Route::get('/reiseziele', [DestinationPageController::class, 'index'])->name('destinations.index');
Route::get('/reiseziele/{slug}', [DestinationPageController::class, 'show'])->name('destinations.show');
Route::get('/sansibar-touren', [TourController::class, 'index'])->name('tours.index');
Route::get('/sansibar-touren/tagesausfluege', [TourController::class, 'dayTrips'])->name('tours.dayTrips');
Route::get('/sansibar-touren/mehrtagestouren', [TourController::class, 'multiDay'])->name('tours.multiDay');
Route::get('/suche', [TourController::class, 'search'])->name('tours.search');
Route::get('/sansibar-touren/{slug}', [TourController::class, 'show'])->name('tours.show');

Route::post('/wunschliste/{tour}', [TourController::class, 'toggleWishlist'])->name('wishlist.toggle');
Route::get('/wunschliste', [TourController::class, 'wishlist'])->name('wishlist.index');

Route::get('/bewertungen', [ReviewController::class, 'index'])->name('reviews.index');
Route::post('/sansibar-touren/{tour}/bewertung', [ReviewController::class, 'store'])->name('reviews.store')->middleware(['throttle:public-forms', 'antispam']);

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/buchen/{slug}', [BookingController::class, 'create'])->name('booking.create');
Route::post('/buchen/{slug}', [BookingController::class, 'store'])->name('booking.store')->middleware(['throttle:public-forms', 'antispam']);
Route::get('/buchung-bestaetigung', [BookingController::class, 'confirmation'])->name('booking.confirmation');

Route::get('/anfrage/{slug}', [EnquiryController::class, 'create'])->name('enquiry.create');
Route::post('/anfrage/{slug}', [EnquiryController::class, 'store'])->name('enquiry.store')->middleware(['throttle:public-forms', 'antispam']);
Route::get('/anfrage-bestaetigung', [EnquiryController::class, 'confirmation'])->name('enquiry.confirmation');

// Dedicated conversion destination for Google Ads / GA4. Noindexed.
Route::view('/danke', 'frontend.danke.index')->name('thank-you');

Route::get('/kontakt', [ContactController::class, 'index'])->name('contact');
Route::post('/kontakt', [ContactController::class, 'store'])->name('contact.store')->middleware(['throttle:public-forms', 'antispam']);
// Fresh CSRF token for forms on pages that stayed open a long time (see frontend layout).
Route::get('/csrf-token', fn () => response()->json(['token' => csrf_token()])->header('Cache-Control', 'no-store, private'))
    ->middleware('throttle:60,1')->name('csrf.refresh');
Route::post('/newsletter', [ContactController::class, 'newsletter'])->name('newsletter.store')->middleware(['throttle:public-forms', 'antispam']);

Route::get('/impressum', [HomeController::class, 'impressum'])->name('legal.impressum');
Route::get('/datenschutz', [HomeController::class, 'datenschutz'])->name('legal.datenschutz');
Route::get('/cookie-richtlinie', [HomeController::class, 'cookiePolicy'])->name('legal.cookies');
Route::get('/agb', [HomeController::class, 'agb'])->name('legal.agb');

/*
|--------------------------------------------------------------------------
| Admin CMS
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AdminAuthController::class, 'login'])->name('login');
    Route::post('logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware('admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('analytics', [DashboardController::class, 'analytics'])->name('analytics');

        Route::resource('tours', TourAdminController::class);
        Route::post('tours/{tour}/toggle-featured', [TourAdminController::class, 'toggleFeatured'])->name('tours.toggle-featured');
        Route::post('tours/{tour}/toggle-active', [TourAdminController::class, 'toggleActive'])->name('tours.toggle-active');
        Route::post('tours/{tour}/gallery', [TourAdminController::class, 'uploadGallery'])->name('tours.gallery.upload');
        Route::delete('tours/{tour}/gallery/{gallery}', [TourAdminController::class, 'destroyGalleryImage'])->name('tours.gallery.destroy');

        Route::get('gallery', [\App\Http\Controllers\Admin\GalleryAdminController::class, 'index'])->name('gallery.index');
        Route::put('gallery', [\App\Http\Controllers\Admin\GalleryAdminController::class, 'save'])->name('gallery.save');
        Route::resource('destinations', DestinationController::class);
        Route::post('destinations/{destination}/toggle/{field}', [DestinationController::class, 'toggle'])->name('destinations.toggle');
        Route::post('destinations/{destination}/move/{direction}', [DestinationController::class, 'move'])->name('destinations.move')->whereIn('direction', ['up', 'down']);
        Route::resource('categories', AdminCategoryController::class);
        Route::resource('blog-categories', AdminBlogCategoryController::class);
        Route::resource('blog', BlogAdminController::class);

        Route::get('bookings', [BookingAdminController::class, 'index'])->name('bookings.index');
        Route::get('bookings/{booking}', [BookingAdminController::class, 'show'])->name('bookings.show');
        Route::patch('bookings/{booking}/status', [BookingAdminController::class, 'updateStatus'])->name('bookings.status');
        Route::get('bookings/{booking}/pdf', [BookingAdminController::class, 'downloadPdf'])->name('bookings.pdf');

        Route::get('enquiries', [EnquiryAdminController::class, 'index'])->name('enquiries.index');
        Route::get('enquiries/{enquiry}', [EnquiryAdminController::class, 'show'])->name('enquiries.show');
        Route::patch('enquiries/{enquiry}/status', [EnquiryAdminController::class, 'updateStatus'])->name('enquiries.status');
        Route::delete('enquiries/bulk', [EnquiryAdminController::class, 'bulkDestroy'])->name('enquiries.bulk-destroy');
        Route::delete('enquiries/{enquiry}', [EnquiryAdminController::class, 'destroy'])->name('enquiries.destroy');

        Route::get('reviews', [ReviewAdminController::class, 'index'])->name('reviews.index');
        Route::post('reviews/{review}/approve', [ReviewAdminController::class, 'approve'])->name('reviews.approve');
        Route::delete('reviews/{review}', [ReviewAdminController::class, 'destroy'])->name('reviews.destroy');

        Route::resource('users', AdminUserController::class);

        Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');
        Route::post('settings/indexnow', [SettingsController::class, 'indexNow'])->name('settings.indexnow')->middleware('throttle:6,1');
        Route::get('newsletter', [SettingsController::class, 'newsletter'])->name('newsletter.index');
        Route::get('newsletter/export', [SettingsController::class, 'exportNewsletter'])->name('newsletter.export');
        Route::delete('newsletter/bulk', [SettingsController::class, 'bulkDestroySubscribers'])->name('newsletter.bulk-destroy');
        Route::delete('newsletter/{subscriber}', [SettingsController::class, 'destroySubscriber'])->name('newsletter.destroy');
        Route::get('messages', [SettingsController::class, 'messages'])->name('messages.index');
        Route::get('messages/{contactMessage}', [SettingsController::class, 'showMessage'])->name('messages.show');
        Route::delete('messages/bulk', [SettingsController::class, 'bulkDestroyMessages'])->name('messages.bulk-destroy');
        Route::delete('messages/{contactMessage}', [SettingsController::class, 'destroyMessage'])->name('messages.destroy');

        Route::get('profile', [\App\Http\Controllers\Admin\ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [\App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');
        Route::put('profile/password', [\App\Http\Controllers\Admin\ProfileController::class, 'updatePassword'])->name('profile.password');

        Route::get('media', [MediaController::class, 'index'])->name('media.index');
        Route::get('media/browse', [MediaController::class, 'browse'])->name('media.browse');
        Route::post('media', [MediaController::class, 'upload'])->name('media.upload');
        Route::post('media/import', [MediaController::class, 'import'])->name('media.import');
        Route::delete('media/bulk', [MediaController::class, 'bulkDestroy'])->name('media.bulk-destroy');
        Route::patch('media/{media}', [MediaController::class, 'update'])->name('media.update');
        Route::delete('media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');

        Route::resource('hero-slides', HeroSlideController::class);
        Route::post('hero-slides/reorder', [HeroSlideController::class, 'reorder'])->name('hero-slides.reorder');
        Route::post('hero-slides/{heroSlide}/toggle-active', [HeroSlideController::class, 'toggleActive'])->name('hero-slides.toggle-active');

        Route::get('content/home', [SiteContentController::class, 'home'])->name('content.home');
        Route::post('content/home', [SiteContentController::class, 'saveHome'])->name('content.home');
        Route::get('content/about', [SiteContentController::class, 'about'])->name('content.about');
        Route::post('content/about', [SiteContentController::class, 'saveAbout'])->name('content.about');
        // The old Images page was replaced by Site Content → Home Page.
        Route::get('content/images', fn () => redirect()->route('admin.content.home'));
        Route::get('content/layout', [SiteContentController::class, 'layout'])->name('content.layout');
        Route::post('content/layout', [SiteContentController::class, 'saveLayout'])->name('content.layout');
        // Colours moved into Settings → Colors; keep the old address working.
        Route::get('content/colors', fn () => redirect()->to(route('admin.settings.index').'#colors'))->name('content.colors');
    });
});
