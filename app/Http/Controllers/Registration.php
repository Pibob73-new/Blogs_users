<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class Registration extends Controller
{
    public function store(Request $request)
    {
        if(self::checkEmail($request->email) || self::checkPassword($request->password))
            return response()->json(['message' => 'dublicate email or password']);

        $user = User::create($request->only(['name','password','email']));
        
        return $user->createToken('user_token', ['list_blog', 'self_blog'])->plainTextToken;
    }

    private function checkEmail($email){
        return User::query()->where('email', $email)->exists();
    }

    private function checkPassword($password){
        return User::query()->where('password', $password)->exists();
    }

}
