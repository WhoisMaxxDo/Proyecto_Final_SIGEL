<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Http\Requests\RegistrarPrestamoRequest;
use Illuminate\Http\RedirectResponse;

class PrestamoController extends Controller
{
    public function create(): View
    {
        return view('prestamos.crear');
    }
    public function store(RegistrarPrestamoRequest $request): RedirectResponse
    {
        return redirect()
            ->route('prestamos.create')
            ->withInput($request->validated())
            ->with('mensaje', 'Las fechas son válidas.');
    }
}