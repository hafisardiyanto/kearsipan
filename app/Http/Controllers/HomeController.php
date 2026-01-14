<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        Route::get('/dashboard', [HomeController::class, 'index'])
        ->middleware('role:hrd'); // <-- Menggunakan role 'hrd'
    }
}
