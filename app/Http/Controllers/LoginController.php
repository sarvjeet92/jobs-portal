<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class LoginController extends Controller
{
    public function login(Request $request)
    {   
        //dd($request);
        $data = $request->validate([
            'name' => ['required'],
            'user' => ['required', 'email'],
            'pass' => ['required'],
        ]);

        //dd($request);

        $user = User::where('email', $data['user'])
            ->where('password', $data['pass'])
            ->first();

       // $request->session()->regenerate();
       // $request->session()->put('user_id', $user->id);

        return redirect()
            ->route('dashboarda')
            ->with('success', 'Login successful.');    
         
    }
}
