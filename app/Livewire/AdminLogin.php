<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;

#[Layout('layouts.guest')] // Use Guest Layout for standalone login page
class AdminLogin extends Component
{
    public $email = '';
    public $password = '';
    public $remember = false;

    protected $rules = [
        'email' => 'required|email',
        'password' => 'required',
    ];

    public function mount()
    {
        if (Auth::check()) {
            if (Auth::user()->role->name === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            Auth::logout();
        }
    }

    public function login()
    {
        $this->validate();

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            session()->regenerate();

            if (Auth::user()->role->name !== 'admin') {
                Auth::logout();
                $this->addError('email', 'Access denied. Admins only.');
                return;
            }

            return redirect()->route('admin.dashboard');
        }

        $this->addError('email', 'The provided credentials do not match our records.');
    }

    public function render()
    {
        return view('livewire.admin-login');
    }
}
