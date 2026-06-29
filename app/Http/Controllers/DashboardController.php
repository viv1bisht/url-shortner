<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
public function index()
{
    $role = auth()->user()->role->name;

    if ($role == 'SuperAdmin') {
        return view('dashboard.superadmin');
    }

    if ($role == 'Admin') {
        return view('dashboard.admin');
    }

    if ($role == 'Member') {
        return view('dashboard.member');
    }

    if ($role == 'Sales') {
        return view('dashboard.sales');
    }

    if ($role == 'Manager') {
        return view('dashboard.manager');
    }

    abort(403);
}
}