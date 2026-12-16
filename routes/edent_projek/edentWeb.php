
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\edent_projek\SampleController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('/sample', SampleController::class);
