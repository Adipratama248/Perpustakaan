<?php

namespace App\Http\Controllers\Api;

use App\Models\user;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RegisterController1 extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }
    
    public function register(Request $request)
    {
        //set validation
        $validator = Validator::make($request->all(), [
            'name'      => 'required',
            'email'     => 'required|email|unique:users',
            'password'  => 'required|min:8|'
        ]);

        //if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        //create user
        $user = User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => bcrypt($request->password)
        ]);

        //return response JSON user is created
        if($user) {
            // return response()->json([
            //     'success' => true,
            //     'user'    => $user,  
            // ], 201);
            return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
        }

        //return JSON process insert failed 
        return response()->json([
            'success' => false,
        ], 409);

    }

    
}
