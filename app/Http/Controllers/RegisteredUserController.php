<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;

class RegisteredUserController extends Controller
{
    //
    public function create(){
        return view('auth.signup');
    }

    public function store(){

        $att = request()->validate([
            'first_name' => ['required'],
            'last_name' => ['required'],
            'email' => ['required', 'email', 'max:254'],
            'password' => ['required', Password::min(6)],
        ]);

        $user = User::create($att);

        Auth::login($user);

        event(new Registered($user));

        return redirect('/email/verify');
    }
}
