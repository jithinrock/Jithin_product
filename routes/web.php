<?php

use App\Http\Controllers\ExportImportReportController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('products/viewSoftDeleted',[ProductController::class,'viewSoftDeleted'])->name('products.viewSoftDeleted');
Route::post('products/restore/{id}',[ProductController::class,'restore'])->name('products.restore');
Route::delete('products/forceDelete/{id}',[ProductController::class,'forceDelete'])->name('products.forceDelete');
Route::resource('products',ProductController::class );
Route::get('products/states/{country}',[ProductController::class,'getStates'])->name('getStates');
Route::get('export/{id}/pdf',[ExportImportReportController::class,'exportPdf'])->name('products.pdf');

