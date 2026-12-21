<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ChefController extends Controller
{
    public function index()
    {
        return view('chefRegister');
    }

    public function storeChef(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed'
        ]);

        $user = new User([
            'name' => $data['name'],
            'email' => $data['email'],
        ]);
        $user->password = Hash::make($data['password']);
        $user->role = 'chef';
        $user->save();

        Auth::login($user);
        return redirect ('/login');
    }
}
