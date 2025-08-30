<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //
     public function index(){
        return view('welcome');

    }

    public function register(){
        return view('auth.register');
    }

   public function checkuser(Request $request){
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:6',
    ]);
    
    $credentials = $request->only('email', 'password');

    // if (Auth::attempt($credentials)) {
    //     return redirect()->route('users.show');
    // } else {
    //     return redirect()->back()->withErrors(['email' => 'Invalid credentials']);

    if (!$credentials) {
        return redirect()->back()->withErrors(['email' => 'Invalid credentials']);
    }

    return redirect()->route('users.show')->with('status', 'Login successful');
    // }
}

 public function storeuser(Request $request){
    request()->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:6|confirmed',
        'gender' => 'required',
        'age' => 'required|integer',
    ]);

    User::create([
        'name'=> $request->name,
        'email'=> $request->email,
        'password'=> Hash::make($request->password),
        'gender'=> $request->gender,
        'nationalty'=> $request->nationalty,
        'age'=> $request->age,
    ]);
    return to_route('users.show');
 }
}
