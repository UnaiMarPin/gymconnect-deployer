<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('welcome-gym', [
            'estat' => 'OK',
            'versio' => 'R3M1 - Laravel'
        ]);
    }

    public function health()
    {
        return response()->json([
            'status' => 'healthy',
            'app' => config('app.name'),
            'timestamp' => now()->toIso8601String()
        ]);
    }
}