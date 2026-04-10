<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request){
        $request->validate([
            'name'=> 'required|string|max:25',
            'username' => 'required|string|max:255|unique:users',
            'phone' => 'required|string|max:10|unique:users',
            'password' => 'required|min:6'
        ]);
    
        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email'=>$request->username,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);
    
        return response()->json([
            'status' => true,
            'token' => $user->createToken('api-token')->plainTextToken,
            'user' => $user,
            'msg' => "Register successful"
        ]);
    }

    public function login(Request $request){
        $request->validate([
            'login'=>'required',
            'password' => 'required'
        ]);

        $login = $request->login;

        $field = preg_match('/^[1-9][0-9]{0,15}$/',$login) ? 'phone' : 'username';

        if(!Auth::attempt([$field => $login, 'password' => $request->password])){
            return response()->json([
                'status' => 'failed',
                'message' =>'Invalid Crendetials'
            ],401);
        }

        $user= Auth::user();

        return response()->json([
            'status' => 'Success',
            'token'=> $user->createToken('api-token')->plainTextToken,
            'user' => $user,
        ]);
    }

    public function logout(Request $request){
        return $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => 'true',
            'message' => 'Logged out'
        ]);
    }

    public function user(Request $request){
       // $user = Auth::User();

        return response()->json($request->user());

    }
}
