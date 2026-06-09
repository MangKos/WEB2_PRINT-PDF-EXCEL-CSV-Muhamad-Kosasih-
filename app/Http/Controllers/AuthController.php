<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        return response()->json([
            'message' => 'Register berhasil'
        ]);
    }

    public function login(Request $request)
    {
        return response()->json([
            'message' => 'Login berhasil'
        ]);
    }
}