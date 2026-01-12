<?php

use Illuminate\Support\Facades\Route;

Route::prefix('backend')->group (function() {
    include "_/backend.php";
});
