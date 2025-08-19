<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoanController;

/*
|--------------------------------------------------------------------------
| API Routes (emprunts-service)
|--------------------------------------------------------------------------
| Préfixées automatiquement par /api (voir bootstrap/app.php)
*/

// Health check
Route::get('/health', fn () => response()->json(['status' => 'ok']));

// Emprunts (CRUD minimal + actions)
Route::get('/loans', [LoanController::class, 'index']);
Route::put('/loans/{loan}/return', [LoanController::class, 'returnLoan']); // retourner un livre (incrémente stock côté catalogue)
Route::get('/loans/{loan}', [LoanController::class, 'show']);
Route::post('/loans', [LoanController::class, 'store']);                 // créer un emprunt (décrémente stock côté catalogue)
Route::post('/loans/{loan}/return', [LoanController::class, 'returnLoan']); // retourner un livre (incrémente stock côté catalogue)
Route::get('/loans/history', [LoanController::class, 'history']);        // historique par borrower_name