<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $role = auth()->user()->role;
        return redirect()->route("{$role}.dashboard");
    }

    public function admin()      { return view('dash.admin'); }
    public function operations() { return view('dash.operations'); }
    public function medical()    { return view('dash.medical'); }
    public function finance()    { return view('dash.finance'); }
    public function partner()    { return view('dash.partner'); }
    public function patient()    { return view('dash.patient'); }
}
