<?php

use Illuminate\Support\Facades\Route;

// مثال بسيط لاختبار الـ API
Route::middleware('api')->get('/ping', function () {
    return response()->json(['ok' => true]);
});
