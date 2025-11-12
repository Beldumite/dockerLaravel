<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BeldumControl extends Controller
{
    public function index() {
        return view('bel');
    }
}
