<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        // Dohvaćamo sve korisnike zajedno s njihovim ulogama
        $users = User::with('role')->get();
        
        return view('admin.users.index', compact('users'));
    }
}