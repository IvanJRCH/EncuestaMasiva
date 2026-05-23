<?php

namespace App\Http\Controllers;
use App;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Log;

class ControladorVentanas extends Controller
{
    public function home() {
        return Inertia::render('Home',['csrf'=>csrf_token()]);
    }

    public function dashboard()
    {
        return Inertia::render('Dashboard',['csrf'=>csrf_token(),'auth'=>Auth::user()]);
    }

    public function Metricas()
    {
        return Inertia::render('Metricas',['csrf'=>csrf_token(),'auth'=>Auth::user()]);
    }
}
