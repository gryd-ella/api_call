use App\Http\Controllers\Api\TechProductController;

Route::get('/tech-products', [TechProductController::class, 'index']);
Route::post('/tech-products', [TechProductController::class, 'store']);
Route::put('/tech-products/{techProduct}', [TechProductController::class, 'update']);
Route::delete('/tech-products/{techProduct}', [TechProductController::class, 'destroy']);
Route::delete('/tech-products/truncate', [TechProductController::class, 'truncate']);
