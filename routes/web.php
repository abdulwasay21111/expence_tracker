<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::middleware("guest")->group(function () {

    // show register Form
    Route::get("/register", [AuthController::class, "registerForm"])->name("show_register_form");

    // show login form
    Route::get("/login", [AuthController::class, "loginForm"])->name("show_login_form");

    //store and register user

    Route::post("/register", [AuthController::class, "register"])->name("register_user");

    // login user
    Route::post("/login", [AuthController::class, "login"])->name("login_user");

    Route::get("/index", [AuthController::class, "home"])->name("home_page");
});
