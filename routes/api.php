<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WhatsAppController;


Route::get('/test', function () {
    return response()->json(['status' => 'API is working']);
});
Route::post('/whatsapp/webhook', [WhatsAppController::class, 'receive']);
Route::get('/whatsapp/reply/{whatsapp_user}', [WhatsAppController::class, 'getLastReply']);
