<?php

use App\Http\Controllers\LandingSettings;
use App\Services\LandingView;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function (LandingView $landingView) {
    return view("landing", [
        'header' => $landingView->getHeaderFields(),
        'banner' => $landingView->getBannerFields(),
        'aboutUs' => $landingView->getAboutUsFields(),
//        'clients' => $landingView->getClientsFields(),
        'services' => $landingView->getServiceFields(),
//        'team' => $landingView->getCommandFields(),
        'gallery' => $landingView->getGalleryFields(),
        'footer' => $landingView->getFooterFields(),
//        'news' => $landingView->getNewsFields(),
        "reviews" => collect($landingView->getReviewsFields()["list"])->chunk(2)->toArray()
    ]);

})->name('home');

/*Route::get('/landing', function () {
    return view("landing");
})->name("mainLending");*/

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::post("/api/saveHeaderBlock", [LandingSettings::class, "saveHeaderBlock"])->name("saveHeaderBlock");
Route::post("/api/saveBannerBlock", [LandingSettings::class, "saveBannerBlock"])->name("saveBannerBlock");
Route::post("/api/saveAboutUsBlock", [LandingSettings::class, "saveAboutUsBlock"])->name("saveAboutUsBlock");
Route::post("/api/saveCommandBlock", [LandingSettings::class, "saveCommandBlock"])->name("saveCommandBlock");
Route::post("/api/saveServiceBlock", [LandingSettings::class, "saveServiceBlock"])->name("saveServiceBlock");
Route::post("/api/saveNewsBlock", [LandingSettings::class, "saveNewsBlock"])->name("saveNewsBlock");
Route::post("/api/saveGalleryBlock", [LandingSettings::class, "saveGalleryBlock"])->name("saveGalleryBlock");
Route::post("/api/saveClientsBlock", [LandingSettings::class, "saveClientsBlock"])->name("saveClientsBlock");
Route::post("/api/saveFooterBlock", [LandingSettings::class, "saveFooterBlock"])->name("saveFooterBlock");


require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
