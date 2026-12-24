<?php

namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function login(Request $request){

        // 1. Valida o preenchimento dos campos
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Tenta autenticar no banco de dados (tabela users)
        /*if (Auth::attempt($credentials)) {
            // Regenera a sessão por segurança
            $request->session()->regenerate();

            // Redireciona para a área restrita
            return redirect()->intended('/dashboard');
        }

        // 3. Retorna com erro caso e-mail ou senha estejam incorretos
        return back()->withErrors([
            'email' => 'As credenciais informadas não conferem com nossos registros.',
        ])->onlyInput('email');*/

        return redirect()->intended('/dashboard');
        
    }

    public function dashboard(){

        return view('dashboard');

    }

}
