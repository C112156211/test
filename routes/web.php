<?php

use App\Http\Controllers\PodcastController;
use App\Services\Service;
use Illuminate\Support\Facades\Route;

Route::get('/podcasts/{id}', [PodcastController::class, 'show'])->name('podcasts.show');

Route::get('/service/message', function (Service $service) {
    return view('service.message', [
        'message' => $service->getMessage(),
    ]);
});

Route::get('/service/second-message', function (Service $service) {
    return view('service.second-message', [
        'message' => $service->getSecondMessage(),
    ]);
});

Route::get('/', function (Service $service) {
    return view('service.index', [
        'firstMessage' => $service->getMessage(),
        'secondMessage' => $service->getSecondMessage(),
    ]);
});
