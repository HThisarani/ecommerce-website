<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Default route to get authenticated user info
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Login route
Route::post('/login', function (Request $request) {
    // Validate incoming request data
    $fields = $request->validate([
        'email' => 'required|string|email',
        'password' => 'required|string',
    ]);

    // Find user by email
    $user = User::where('email', $fields['email'])->first();

    // Check user exists and password matches
    if (!$user || !Hash::check($fields['password'], $user->password)) {
        return response([
            'message' => 'Invalid credentials'
        ], 401);
    }

    // Create token for user (using Laravel Sanctum)
    $token = $user->createToken('auth_token')->plainTextToken;

    // Return user data and token
    return response([
        'user' => $user,
        'token' => $token
    ], 200);
});
