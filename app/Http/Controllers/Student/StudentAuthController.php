<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;

class StudentAuthController extends Controller
{
    public function register(){
        return view('student_panel.register');
    }

    public function storeRegister(Request $request){

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:students',
            'password' => 'required|string|min:3|confirmed',
        ]);

        $student = Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        auth()->guard('student')->login($student);

        return redirect()->route('student_panel.dashboard');
    }



    public function login(){
        return view('student_panel.login');
    }

    public function checkLogin(Request $request){

        $credentials = $request->validate([
            'email' => 'required|string',
            'password' => 'required|string'
        ]);

        if(auth()->guard('student')->attempt($credentials)){
            return redirect()->route('student_panel.dashboard');
        }

        return back()->withErrors(['username' => 'Invalid credentials'])->withInput();
    }

    public function dashboard(){
        return view('student_panel.dashboard');
    }

    
    public function logout(){
        auth()->guard('student')->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('student_panel.login');
    }

}
