<?php

use App\Http\Controllers\AffiliateRedirectController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogController::class, 'home'])->name('home');

Route::get('/pelajaran/{subject}', [CatalogController::class, 'levels'])->name('catalog.levels');
Route::get('/pelajaran/{subject}/{level}', [CatalogController::class, 'grades'])->name('catalog.grades');
Route::get('/pelajaran/{subject}/{level}/{grade}', [CatalogController::class, 'examSets'])->name('catalog.exam-sets');

Route::get('/soal/{examSet}', [ExamController::class, 'intro'])->name('exam.intro');
Route::post('/soal/{examSet}/mulai', [ExamController::class, 'start'])
    ->middleware('throttle:submit-attempt')
    ->name('exam.start');

Route::get('/kerjakan/{attempt:uuid}', [ExamController::class, 'work'])->name('attempt.work');
Route::post('/kerjakan/{attempt:uuid}/kirim', [ExamController::class, 'submit'])
    ->middleware('throttle:submit-attempt')
    ->name('attempt.submit');

Route::get('/hasil/{attempt:uuid}', [ExamController::class, 'result'])->name('attempt.result');
Route::get('/hasil/{attempt:uuid}/pembahasan', [ExamController::class, 'explanation'])->name('attempt.explanation');
Route::post('/hasil/{attempt:uuid}/buka-pembahasan', [ExamController::class, 'unlockExplanation'])
    ->middleware('throttle:submit-attempt')
    ->name('attempt.unlock');

Route::get('/go/{affiliateLink}', AffiliateRedirectController::class)
    ->middleware('throttle:affiliate-go')
    ->name('affiliate.go');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('seo.robots');
Route::get('/llms.txt', [SeoController::class, 'llms'])->name('seo.llms');
Route::get('/llms-full.txt', [SeoController::class, 'llmsFull'])->name('seo.llms-full');
