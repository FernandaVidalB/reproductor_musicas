<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Musica
 *
 * @property $id
 * @property $titulo
 * @property $artista
 * @property $album
 * @property $genero
 * @property $fecha_lanzamiento
 * @property $duracion_segundos
 * @property $url_portada
 * @property $url_audio
 * @property $descripcion
 * @property $created_at
 * @property $updated_at
 *
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Musica extends Model
{
    
    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['titulo', 'artista', 'album', 'genero', 'fecha_lanzamiento', 'duracion_segundos', 'url_portada', 'url_audio', 'descripcion'];


}
