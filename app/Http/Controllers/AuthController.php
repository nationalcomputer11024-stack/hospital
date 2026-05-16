<?php
namespace App\Http\Controllers;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller{
public function showLoginForm(){return view('auth.login');}
public function showRegisterForm(){return view('auth.register');}
public function login(LoginRequest $request){Auth::attempt($request->validated());$request->session()->regenerate();return redirect()->route('dashboard');}
public function register(RegisterRequest $request){$data=$request->validated();$data['password']=Hash::make($data['password']);Auth::login(User::create($data));return redirect()->route('dashboard');}
public function logout(){Auth::logout();request()->session()->invalidate();return redirect()->route('login');}}
