<?php

namespace App\Http\Controllers\Trainer;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Trainer;
use Illuminate\Support\Facades\Auth;

class TrainerAuthController extends Controller
{
    public function register(){
        return view('trainer_panel.register');
    }

    public function storeRegister(Request $request){

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:trainers',
            'password' => 'required|string|min:3|confirmed',
        ]);

        $trainer = Trainer::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        auth()->guard('trainer')->login($trainer);

        return redirect()->route('trainer_panel.dashboard');
    }
    public function login(){
        return view('trainer_panel.login');
    }
    public function checkLogin(Request $request){

        $credentials = $request->validate([
            'email' => 'required|string',
            'password' => 'required|string'
        ]);

        if(auth()->guard('trainer')->attempt($credentials)){
            return redirect()->route('trainer_panel.dashboard');
        }

        return back()->withErrors(['username' => 'Invalid credentials'])->withInput();
    }
    public function dashboard(){
        return view('trainer_panel.dashboard');
    }
    public function logout(){
        auth()->guard('trainer')->logout();
        return redirect()->route('trainer.login');
    }
}

