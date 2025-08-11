<?php
// routes/web.php

use App\Http\Controllers\PublicTalkController;

Route::get('/talks/{slug}', [PublicTalkController::class, 'show'])->name('public.talks.show');
