<?php

use App\Jobs\SendWelcomeEmail;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    // $job = new SendWelcomeEmail();
    // $job->handle();

    // SendWelcomeEmail::dispatch();
    // SendWelcomeEmail::dispatch()->delay(5);
    // SendWelcomeEmail::dispatch()->delay(now()->addSeconds(0.6));
    SendWelcomeEmail::dispatch();
    
    return view('welcome');
});
