<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function getUser($name)
    {
        return view('login', ["name" => $name]);
    }
}
