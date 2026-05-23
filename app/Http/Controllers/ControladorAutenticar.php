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

class ControladorAutenticar extends Controller
{
    public function login ( Request $request ) {

        $validator = Validator::make(request()->all(), [
            'correo' => 'required|email|exists:users,email',
            'password' => 'required|min:8',
        ]);
  
        if($validator->fails()){
            return response()->json([
                'res' => false,
                'msg' => implode(', ', $validator->errors()->all() )
            ], 400);
        }

        if ( Auth::attempt(['email' => $request->correo, 'password' => $request->password]) ) {
            $request->session()->regenerate();

            return response()->json([
                'res' => true,
                'msg' => 'ok'
            ]);
        }

        //auth()->logout();
        return response()->json(['res' => false,'msg' => 'Credenciales Invalidas.'], 401);
    }

    public function logout()
    {
        auth()->logout();

        return response()->json(['res'=> true, 'msg' => 'ok']);
    }
}
