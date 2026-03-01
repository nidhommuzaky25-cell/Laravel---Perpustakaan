<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // karena file ada di resources/views/pages/admin.blade.php
        return view('pages.user.admin');
    }
}
