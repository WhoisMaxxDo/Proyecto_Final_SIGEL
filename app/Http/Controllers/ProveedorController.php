<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proveedor;
use Illuminate\View\View;

class ProveedorController extends Controller
{
    public function index(): View
    {
        $proveedores = Proveedor::query()
            ->orderBy('nombre')
            ->orderBy('id')
            ->simplePaginate(10);

        return view('proveedores.index', ['proveedores' => $proveedores]);
    }

}
