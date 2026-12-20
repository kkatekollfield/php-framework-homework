<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return view('profile', [
            'name' => $user->name,
            'email' => $user->email,
            'id' => $user->id,
        ]);
    }
}
