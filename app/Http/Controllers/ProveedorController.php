<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proveedor;
use Illuminate\View\View;
use App\Http\Requests\GuardarProveedorRequest;
use Illuminate\Http\RedirectResponse;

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

    public function create(): View
    {
        return view('proveedores.crear', ['proveedor' => new Proveedor()]);
    }

    public function store(GuardarProveedorRequest $request): RedirectResponse
    {
        Proveedor::create($request->validated());

        return redirect()->route('proveedores.index')
            ->with('mensaje', 'Se guardo el proveedor.');
    }

    public function edit(Proveedor $proveedor): View
    {
        return view('proveedores.editar', ['proveedor' => $proveedor]);
    }

    public function update(GuardarProveedorRequest $request, Proveedor $proveedor): RedirectResponse
    {
        $proveedor->update($request->validated());

        return redirect()->route('proveedores.index')
            ->with('mensaje', 'Se actualizaron los datos del proveedor.');
    }
    public function destroy(Proveedor $proveedor): RedirectResponse
    {
        $proveedor->delete();

        return redirect()->route('proveedores.index')
            ->with('mensaje', 'Se elimino el proveedor.');
    }

}
