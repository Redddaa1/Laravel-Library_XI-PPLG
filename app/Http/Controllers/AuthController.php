<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function index(): View{
        $users = User::all();
        return view(view: "auth.login", data: compact(var_name: 'users'));
    }
    public function register(): View{
        $users = User::all();
        return view(view: "auth.register");
    }

    
}
