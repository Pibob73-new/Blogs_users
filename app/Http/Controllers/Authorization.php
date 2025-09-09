<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class Authorization extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = User::query()->where('email', $request->email)->where('password', $request->password)->first();
        if($user)
            return $user->createToken('user_token', ['list_blog', 'self_blog'])->plainTextToken;
        return response()->json(['message' => 'incorrect email or password']);
    }

}
