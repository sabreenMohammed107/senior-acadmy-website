<?php

use App\Http\Controllers\Site\FormController;
use App\Http\Controllers\Site\PageController;
use Illuminate\Support\Facades\Route;

Route::controller(PageController::class)->name('site.')->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('courses', 'courses')->name('courses');
    Route::get('about', 'about')->name('about');
    Route::get('testimonials', 'testimonials')->name('testimonials');
    Route::get('blog', 'blog')->name('blog');
    Route::get('jobs', 'jobs')->name('jobs');
    Route::get('instructor', 'instructor')->name('instructor');
    Route::get('job-seeker', 'jobSeeker')->name('job-seeker');
    Route::get('login', 'login')->name('login');
    Route::get('devops-diploma', 'devopsDiploma')->name('devops-diploma');
});

// The site's forms post here (see sendForm in public/assets/js/app.js).
Route::controller(FormController::class)->prefix('forms')->name('forms.')->middleware('throttle:forms')->group(function () {
    Route::post('newsletter', 'subscribe')->name('newsletter');
    Route::post('{type}', 'store')->where('type', '[a-z_]+')->name('store');
});

// Old static-site links (index.html, courses.html, ...) keep working.
Route::get('{page}.html', function (string $page) {
    return redirect($page === 'index' ? '/' : '/'.$page, 301);
})->where('page', 'index|courses|about|testimonials|blog|jobs|instructor|job-seeker|login|devops-diploma');
