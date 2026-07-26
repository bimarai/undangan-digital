<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class InvitationController extends Controller
{
    public function index()
    {
        // Menampilkan view, misalnya resources/views/romeo-juliet.blade.php
        return view('romeo-juliet'); 
    }
}