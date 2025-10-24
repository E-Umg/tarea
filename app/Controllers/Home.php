<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Home extends Controller
{
    public function index()
    {
        // Renderiza la vista "home"
        return view('home');
    }
}

