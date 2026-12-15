<?php

namespace App\Http\Requests;

use App\Models\EquipoImagen;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

class SubirImagenEquipoRequest extends FormRequest
{
    private const MENSAJE_CONTENIDO = 'El contenido y la extension de la imagen no son validos.';

    private const MENSAJE_RECEPCION = 'No se pudo recibir la imagen. Revise su tamaño.';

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
            'imagen' => [
                'bail',
                'required',
                'file',
                'max:2048',
                'mimetypes:'.implode(',', array_keys(EquipoImagen::PERMITIDOS)),
                function (string $atributo, mixed $valor, Closure $fallar): void {
                    if (! $valor instanceof UploadedFile) {
                        $fallar(self::MENSAJE_CONTENIDO);

                        return;
                    }

                    $mime = $valor->getMimeType();
                    $extension = strtolower($valor->getClientOriginalExtension());

                    if (! in_array($extension, EquipoImagen::PERMITIDOS[$mime] ?? [], true)) {
                        $fallar(self::MENSAJE_CONTENIDO);
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'imagen.required' => self::MENSAJE_RECEPCION,
            'imagen.uploaded' => self::MENSAJE_RECEPCION,
            'imagen.file' => self::MENSAJE_RECEPCION,
            'imagen.max' => 'La imagen debe pesar como maximo 2 MiB.',
            'imagen.mimetypes' => self::MENSAJE_CONTENIDO,
        ];
    }
}
