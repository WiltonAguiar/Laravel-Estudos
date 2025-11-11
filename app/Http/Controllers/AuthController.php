<?php

namespace App\Http\Controllers;

use App\Models\User;
use Dotenv\Exception\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException as ValidationValidationException;

class AuthController extends Controller
{
    
public function ShowRegister(){

    return view('auth.register');

}

public function ShowLogin(){

    return view('auth.login');

}


public function Register(Request $request){

    $validated = $request->validate([
 'name' => 'required|string|max:255',
'email' => 'required|email|unique:users',
'password' => 'required|string|min:8|confirmed'

    ]);

   $user = User::create($validated);
    Auth::login($user);

    return redirect()->route('lista.index')->with('success', 'Registro realizado!');
}

public function Login(Request $request){

   $validated = $request->validate([

'email' => 'required|email',
'password' => 'required|string'

    ]);

    if(Auth::attempt($validated)){
$request->session()->regenerate();

return redirect()->route('lista.index');
    }
    
throw ValidationValidationException::withMessages([
'credenciais' => 'Credenciais Incorretas'

]);
}

public function logout(Request $request){

    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('auth.login')->with('success', 'Logout!');
}

}
