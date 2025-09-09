<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

class BlogController extends Controller
{
   
    public function index(Request $request)
    {
        if(!in_array($request->sort, ['created_at', 'title']))
            return response()->json('incorrect format to sort. Use created_at or title');

        $blogs = Blog::leftJoin('users', 'users.id', '=', 'blogs.user_id')
        ->select('users.name', 'blogs.title', 'blogs.text', 'blogs.created_at')->orderBy($request->sort);


        if(isset($request->limit)) 
            $blogs->limit($request->limit)->offset($request->offset);
    

        return $blogs->get();
    }


    public function store(Request $request)
    {
        $token = $request->bearerToken('Authorization');
        
        $accessToken = PersonalAccessToken::findToken($token);
        if(!$accessToken) return response()->json('incorrect accesss token');

        $user = $accessToken->tokenable;
        
        $user->blogs()->create($request->only(['title', 'text']));
        return response()->json(['message' => 'save youre blog']);
    }
}
