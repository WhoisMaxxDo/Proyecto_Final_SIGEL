<?php

namespace App\Services;

use App\Models\Rol;
use App\Models\User;
use DomainException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class UsuarioService
{
    public function listar(string $busqueda, int $porPagina, int $pagina): LengthAwarePaginator
    {
        $consulta = User::query()
            ->with('rol')
            ->whereNull('eliminado_en')
            ->when($busqueda !== '', function ($consulta) use ($busqueda) {
                $consulta->where(function ($condicion) use ($busqueda) {
                    $condicion->where('name', 'like', '%'.$busqueda.'%')
                        ->orWhere('email', 'like', '%'.$busqueda.'%');
                });
            })
            ->orderByDesc('id');

        $resultado = (clone $consulta)->paginate($porPagina, ['*'], 'pagina', $pagina);

        if ($pagina > $resultado->lastPage()) {
            $resultado = $consulta->paginate($porPagina, ['*'], 'pagina', $resultado->lastPage());
        }

        return $resultado->withQueryString();
    }

    public function buscar(int $id): User
    {
        return User::whereNull('eliminado_en')->findOrFail($id);
    }

    public function actualizar(User $usuario, array $datos, int $actorId): User
    {
        $rolId = (int) $datos['rol_id'];
        $activo = (bool) $datos['activo'];

        if ($usuario->id === $actorId && $rolId !== Rol::ADMINISTRADOR) {
            throw new DomainException('No puede quitarse su propio rol de administrador.');
        }

        if ($usuario->id === $actorId && ! $activo) {
            throw new DomainException('No puede desactivar su propia cuenta.');
        }

        $usuario->fill([
            'name' => $datos['name'],
            'email' => $datos['email'],
            'rol_id' => $rolId,
            'activo' => $activo,
        ]);

        if (! empty($datos['password'])) {
            $usuario->password = $datos['password'];
        }

        $usuario->save();

        return $usuario;
    }

    public function eliminar(int $id, int $actorId): void
    {
        if ($id === $actorId) {
            throw new DomainException('No puede eliminar su propia cuenta.');
        }

        DB::transaction(function () use ($id): void {
            $usuario = User::whereNull('eliminado_en')
                ->lockForUpdate()
                ->findOrFail($id);

            $usuario->activo = false;
            $usuario->eliminado_en = now();
            $usuario->remember_token = null;
            $usuario->save();
        });
    }

    public function crear(array $datos): User
    {
        return User::create([
            'name' => $datos['name'],
            'email' => $datos['email'],
            'rol_id' => (int) $datos['rol_id'],
            'password' => $datos['password'],
            'activo' => (bool) ($datos['activo'] ?? true),
        ]);
    }
}
