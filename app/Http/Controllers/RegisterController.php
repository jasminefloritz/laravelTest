<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function register(Request $req)
    {
        $validate = $req->validate([
            'name' => 'required|string',
            'email' => 'required||email',
            'password' => 'required|string|confirmed',
        ]);

        $validate['password'] = Hash::make($validate['password']);

        Person::create($validate);
        return redirect('login');
    }
}
