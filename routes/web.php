<?php

use App\Jobs\SendWelcomeEmail;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    // $job = new SendWelcomeEmail();
    // $job->handle();

    SendWelcomeEmail::dispatch();
    
    return view('welcome');
});
