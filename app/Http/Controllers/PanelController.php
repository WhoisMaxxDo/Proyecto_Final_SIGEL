<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class PanelController extends Controller
{
    public function index(Request $request): View
    {
        $usuario = $request->user()->load('rol');

        return view('panel', [
            'usuario' => $usuario,
        ]);
    }
}
