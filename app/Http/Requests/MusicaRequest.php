<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MusicaRequest extends FormRequest
{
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
			'titulo' => 'required|string',
			'artista' => 'required|string',
			'album' => 'string',
			'genero' => 'required|string',
			'fecha_lanzamiento' => 'required',
			'duracion_segundos' => 'required',
			'url_portada' => 'string',
			'url_audio' => 'string',
			'descripcion' => 'string',
        ];
    }
}
