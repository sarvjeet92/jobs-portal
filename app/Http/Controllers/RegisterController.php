<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class RegisterController extends Controller
{
    
    public function register(Request $request)
    {   
        $data = $request->validate([
            'name' => ['required'],
            'user' => ['required', 'email'],
            'pass' => ['required'],
        ]);

        $currenttime = time();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['user'],
            'password'  => $data['pass'],
            'created_at'=> $currenttime,
            'updated_at' => $currenttime,
        ]);


        
        //dd($request->all());


    return redirect()
        ->route('login');
         
    }
}


