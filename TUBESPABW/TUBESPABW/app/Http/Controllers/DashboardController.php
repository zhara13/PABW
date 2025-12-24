<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Menggunakan view Dashboard TrashPoint Anda (resources/views/dashboard/index.blade.php)
        return view('dashboard.index'); 
    }
}