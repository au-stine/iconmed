<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return match($user->role) {
            'admin'    => view('dashboard.admin'),
            'hospital' => view('dashboard.hospital'),
            'retailer' => view('dashboard.retailer'),
            default    => view('dashboard.personal'),
        };
    }
}