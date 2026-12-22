<?php

use App\Http\Controllers\PlantillaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PlantillaController::class, 'galeria'])->name('galeria');
Route::get('/sitemap.xml', [PlantillaController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [PlantillaController::class, 'robots'])->name('robots');

Route::whereIn('slug', ['empresa', 'restaurante', 'portafolio'])->group(function () {
    Route::post('/{slug}/contacto', [PlantillaController::class, 'contacto'])->middleware('throttle:5,1')->name('contacto');
    Route::get('/{slug}/{pagina?}', [PlantillaController::class, 'mostrar'])->name('plantilla');
});
