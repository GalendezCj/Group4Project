<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::select('id', 'name', 'email', 'role', 'status')->get();

        return response()->json([
            'status' => true,
            'users' => $users
        ]);
    }
}
