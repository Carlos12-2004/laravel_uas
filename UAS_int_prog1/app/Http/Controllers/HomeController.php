<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class HomeController extends Controller
{
    public function index()
    {
        // Data genre lagu
        $genres = [
            'Pop',
            'Jazz',
            'Blues',
            'Reggae',
            'Rock',
            
        ];

        return view('home', compact('genres'));
    }
}