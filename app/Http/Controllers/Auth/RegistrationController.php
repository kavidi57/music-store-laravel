<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Actions\Fortify\CreateNewUser;
use Illuminate\Support\Facades\Auth;

class RegistrationController extends Controller
{
    public function store(Request $request, CreateNewUser $creator)
    {
        $user = $creator->create($request->all());

        // Do NOT login the user automatically
        // Auth::login($user); 

        return redirect()->route('login')->with('status', 'Registration successful! Please login.');
    }
}
