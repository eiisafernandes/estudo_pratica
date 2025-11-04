<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component
{
    public $email, $password;

    protected $rules = [
        'email' => 'required|email',
        'password' => 'required|min:6'
    ];

    protected $messages = [
        'nome.required' => 'Este campo é obrigatório',
        'email.required' => 'Este campo é obrigatório',
        'email.email' => 'O campo tem formato de email',
        'password.required' => 'Este campo é obrigatório',
        'password.min' => 'O número mínimo de caracteres é 6'
    ];

    public function login(){

        $this->validate();

        // tenta autenticar com as credenciais informadas
        if(Auth::attempt(['email' => $this->email, 'password' => $this->password])){
            session()->regenerate(); // segurança contra session fixation
            return redirect()->route('user.dashboard'); // redireciona à tela principal
        }

        session()->flash('error', 'Email ou senha incorretos');

    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
