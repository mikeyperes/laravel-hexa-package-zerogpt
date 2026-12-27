<?php

use hexa_package_zerogpt\Http\Controllers\ZeroGptController;
use hexa_package_zerogpt\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth', 'locked', 'system_lock', 'two_factor', 'role'])->group(function () {
    Route::get('zerogpt/settings', [SettingsController::class, 'index'])->name('zerogpt.settings');
    Route::post('zerogpt/settings', [SettingsController::class, 'save'])->name('zerogpt.settings.save');
    Route::post('zerogpt/settings/test', [SettingsController::class, 'test'])->name('zerogpt.settings.test');
    Route::post('zerogpt/test', [ZeroGptController::class, 'testConnection'])->name('zerogpt.test');
    Route::get('raw-zerogpt', [ZeroGptController::class, 'raw'])->name('zerogpt.raw');
    Route::post('zerogpt/detect', [ZeroGptController::class, 'detect'])->name('zerogpt.detect');
});
