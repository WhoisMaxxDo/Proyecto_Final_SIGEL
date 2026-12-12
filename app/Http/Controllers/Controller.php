<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PrestamoController extends Controller
{
    public function create(): View
    {
        return view('prestamos.crear');
    }
}
