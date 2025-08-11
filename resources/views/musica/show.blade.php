@extends('layouts.app')

@section('template_title')
    {{ $musica->name ?? __('Show') . " " . __('Musica') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Musica</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('musicas.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                                <div class="form-group mb-2 mb20">
                                    <strong>Titulo:</strong>
                                    {{ $musica->titulo }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Artista:</strong>
                                    {{ $musica->artista }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Album:</strong>
                                    {{ $musica->album }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Genero:</strong>
                                    {{ $musica->genero }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Fecha Lanzamiento:</strong>
                                    {{ $musica->fecha_lanzamiento }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Duracion Segundos:</strong>
                                    {{ $musica->duracion_segundos }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Url Portada:</strong>
                                    {{ $musica->url_portada }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Url Audio:</strong>
                                    {{ $musica->url_audio }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Descripcion:</strong>
                                    {{ $musica->descripcion }}
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
