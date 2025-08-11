<div class="row padding-1 p-1">
    <div class="col-md-12">
        
        <div class="form-group mb-2 mb20">
            <label for="titulo" class="form-label">{{ __('Titulo') }}</label>
            <input type="text" name="titulo" class="form-control @error('titulo') is-invalid @enderror" value="{{ old('titulo', $musica?->titulo) }}" id="titulo" placeholder="Titulo">
            {!! $errors->first('titulo', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="artista" class="form-label">{{ __('Artista') }}</label>
            <input type="text" name="artista" class="form-control @error('artista') is-invalid @enderror" value="{{ old('artista', $musica?->artista) }}" id="artista" placeholder="Artista">
            {!! $errors->first('artista', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="album" class="form-label">{{ __('Album') }}</label>
            <input type="text" name="album" class="form-control @error('album') is-invalid @enderror" value="{{ old('album', $musica?->album) }}" id="album" placeholder="Album">
            {!! $errors->first('album', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="genero" class="form-label">{{ __('Genero') }}</label>
            <input type="text" name="genero" class="form-control @error('genero') is-invalid @enderror" value="{{ old('genero', $musica?->genero) }}" id="genero" placeholder="Genero">
            {!! $errors->first('genero', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="fecha_lanzamiento" class="form-label">{{ __('Fecha Lanzamiento') }}</label>
            <input type="text" name="fecha_lanzamiento" class="form-control @error('fecha_lanzamiento') is-invalid @enderror" value="{{ old('fecha_lanzamiento', $musica?->fecha_lanzamiento) }}" id="fecha_lanzamiento" placeholder="Fecha Lanzamiento">
            {!! $errors->first('fecha_lanzamiento', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="duracion_segundos" class="form-label">{{ __('Duracion Segundos') }}</label>
            <input type="text" name="duracion_segundos" class="form-control @error('duracion_segundos') is-invalid @enderror" value="{{ old('duracion_segundos', $musica?->duracion_segundos) }}" id="duracion_segundos" placeholder="Duracion Segundos">
            {!! $errors->first('duracion_segundos', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="url_portada" class="form-label">{{ __('Url Portada') }}</label>
            <input type="text" name="url_portada" class="form-control @error('url_portada') is-invalid @enderror" value="{{ old('url_portada', $musica?->url_portada) }}" id="url_portada" placeholder="Url Portada">
            {!! $errors->first('url_portada', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="url_audio" class="form-label">{{ __('Url Audio') }}</label>
            <input type="text" name="url_audio" class="form-control @error('url_audio') is-invalid @enderror" value="{{ old('url_audio', $musica?->url_audio) }}" id="url_audio" placeholder="Url Audio">
            {!! $errors->first('url_audio', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="descripcion" class="form-label">{{ __('Descripcion') }}</label>
            <input type="text" name="descripcion" class="form-control @error('descripcion') is-invalid @enderror" value="{{ old('descripcion', $musica?->descripcion) }}" id="descripcion" placeholder="Descripcion">
            {!! $errors->first('descripcion', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>