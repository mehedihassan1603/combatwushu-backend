<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::select('id','name','email','created_at')->get();

        return response()->json([
            'status' => true,
            'data' => $users
        ]);
    }
}