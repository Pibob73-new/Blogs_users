<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;
use App\Models\Blog;

class UserController extends Controller
{
    public function index(Request $request){
        $token = $request->bearerToken('Authorization');
        $accessToken = PersonalAccessToken::findToken($token);

        $user = $accessToken->tokenable;

        if(!in_array($request->sort, ['created_at', 'title']))
            return response()->json('incorrect format to sort. Use created_at or title');

        $blogs = Blog::leftJoin('users', 'users.id', '=', 'blogs.user_id')
        ->select('users.name', 'blogs.title', 'blogs.text', 'blogs.created_at')
        ->where('users.name', $user['name'])
        ->orderBy($request->sort);


        if(isset($request->limit)) 
            $blogs->limit($request->limit)->offset($request->offset);
    

        return $blogs->get();
    }
}
