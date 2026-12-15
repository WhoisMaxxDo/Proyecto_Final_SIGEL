<?php

namespace App\Http\Requests;

use DateTimeImmutable;
use DateTimeZone;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class FiltroReporteRequest extends FormRequest
{
    public const ZONA_HORARIA = 'America/Costa_Rica';

    public const ESTADOS = ['solicitado', 'aprobado', 'entregado', 'devuelto', 'cancelado'];

    /**
     * @var array{desde: string, hasta: string, inicio_sql: string, fin_sql: string}|null
     */
    private ?array $rango = null;

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'categoria_id' => ['nullable', 'integer', 'exists:categorias,id'],
            'usuario_id' => ['nullable', 'integer', 'exists:users,id'],
            'estado' => ['nullable', 'string', Rule::in(self::ESTADOS)],
            'pagina' => ['nullable', 'integer', 'min:1', 'max:1000000'],
        ];
    }

    public function messages(): array
    {
        return [
            'categoria_id.integer' => 'La categoria no es valida.',
            'categoria_id.exists' => 'La categoria no es valida.',
            'usuario_id.integer' => 'El usuario no es valido.',
            'usuario_id.exists' => 'El usuario no es valido.',
            'estado.string' => 'El estado no es valido.',
            'estado.in' => 'El estado no es valido.',
            'pagina.integer' => 'La pagina no es valida.',
            'pagina.min' => 'La pagina no es valida.',
            'pagina.max' => 'La pagina no es valida.',
        ];
    }

    /**
     * Migrado de leerRangoReporte() del Proyecto 1.
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $error = $this->leerRango();

                if ($error !== null) {
                    $validator->errors()->add('desde', $error);
                }
            },
        ];
    }

    /**
     * Al fallar vuelve a la pagina del reporte (sin el sufijo .csv).
     */
    protected function getRedirectUrl(): string
    {
        $ruta = (string) $this->route()?->getName();

        return route(Str::beforeLast($ruta, '.csv'));
    }

    /**
     * @return array{desde: string, hasta: string, inicio_sql: string, fin_sql: string}
     */
    public function rango(): array
    {
        return $this->rango;
    }

    public function categoriaId(): ?int
    {
        return $this->enteroOpcional('categoria_id');
    }

    public function usuarioId(): ?int
    {
        return $this->enteroOpcional('usuario_id');
    }

    public function estado(): ?string
    {
        return $this->validated('estado');
    }

    public function pagina(): int
    {
        return (int) ($this->validated('pagina') ?? 1);
    }

    /**
     * Parametros para repetir la consulta (enlace CSV), sin la pagina.
     *
     * @param  list<string>  $campos
     * @return array<string, string|int>
     */
    public function filtros(array $campos = []): array
    {
        $filtros = [
            'desde' => $this->rango['desde'],
            'hasta' => $this->rango['hasta'],
        ];

        foreach ($campos as $campo) {
            $valor = $this->validated($campo);

            if ($valor !== null) {
                $filtros[$campo] = $valor;
            }
        }

        return $filtros;
    }

    private function enteroOpcional(string $campo): ?int
    {
        $valor = $this->validated($campo);

        return $valor === null ? null : (int) $valor;
    }

    private function leerRango(): ?string
    {
        $zona = new DateTimeZone(self::ZONA_HORARIA);
        $hoy = new DateTimeImmutable('now', $zona);

        $desdeTexto = $this->query('desde') ?? $hoy->format('Y-m-01');
        $hastaTexto = $this->query('hasta') ?? $hoy->format('Y-m-d');

        if (! is_string($desdeTexto) || ! is_string($hastaTexto)) {
            return 'Las fechas no son validas.';
        }

        $desde = DateTimeImmutable::createFromFormat('!Y-m-d', $desdeTexto, $zona);
        $hasta = DateTimeImmutable::createFromFormat('!Y-m-d', $hastaTexto, $zona);

        if (
            $desde === false
            || $hasta === false
            || $desde->format('Y-m-d') !== $desdeTexto
            || $hasta->format('Y-m-d') !== $hastaTexto
        ) {
            return 'Las fechas deben tener el formato AAAA-MM-DD y ser validas.';
        }

        if ($desde > $hasta) {
            return 'La fecha inicial no puede ser posterior a la final.';
        }

        if ((int) $desde->format('Y') < 1000 || (int) $hasta->format('Y') > 9998) {
            return 'Las fechas estan fuera del rango admitido.';
        }

        $this->rango = [
            'desde' => $desdeTexto,
            'hasta' => $hastaTexto,
            'inicio_sql' => $desde->format('Y-m-d H:i:s'),
            'fin_sql' => $hasta->modify('+1 day')->format('Y-m-d H:i:s'),
        ];

        return null;
    }
}
