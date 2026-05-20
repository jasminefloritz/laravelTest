<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function display()
    {
        $users = Person::all();
        return view('home', compact('users'));
    }
}
