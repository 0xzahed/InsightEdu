<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HelpController extends Controller
{
    /**
     * Show the help center
     */
    public function index(Request $request)
    {
        return view('help.index');
    }
}
