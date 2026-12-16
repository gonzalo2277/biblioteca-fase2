@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="h3 mb-3">Nuevo libro</h1>

    @if ($autores->isEmpty())
        <div class="alert alert-warning">
            No hay autores todavía. Antes de crear un libro tienes que
            <a href="{{ route('autor.create') }}" class="alert-link">dar de alta un autor</a>.
        </div>
    @else
        <form action="{{ route('libro.store') }}" method="POST" class="card card-body">
            @csrf

            <div class="mb-3">
                <label for="autor_id" class="form-label">Autor *</label>
                <select id="autor_id" name="autor_id"
                        class="form-select @error('autor_id') is-invalid @enderror" required>
                    <option value="">— Selecciona un autor —</option>
                    @foreach ($autores as $autor)
                        <option value="{{ $autor->id }}" @selected(old('autor_id') == $autor->id)>
                            {{ $autor->apellidos }}, {{ $autor->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('autor_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="titulo" class="form-label">Título *</label>
                <input type="text" id="titulo" name="titulo" maxlength="200"
                       class="form-control @error('titulo') is-invalid @enderror"
                       value="{{ old('titulo') }}" required>
                @error('titulo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="isbn" class="form-label">ISBN * (10 o 13 dígitos, sin guiones)</label>
                <input type="text" id="isbn" name="isbn" maxlength="13" inputmode="numeric"
                       class="form-control @error('isbn') is-invalid @enderror"
                       value="{{ old('isbn') }}" required>
                @error('isbn')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="anio_publicacion" class="form-label">Año de publicación *</label>
                    <input type="number" id="anio_publicacion" name="anio_publicacion"
                           min="1000" max="{{ date('Y') }}"
                           class="form-control @error('anio_publicacion') is-invalid @enderror"
                           value="{{ old('anio_publicacion') }}" required>
                    @error('anio_publicacion')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="paginas" class="form-label">Páginas</label>
                    <input type="number" id="paginas" name="paginas" min="1"
                           class="form-control @error('paginas') is-invalid @enderror"
                           value="{{ old('paginas') }}">
                    @error('paginas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="sinopsis" class="form-label">Sinopsis (máx. 2000 caracteres)</label>
                <textarea id="sinopsis" name="sinopsis" rows="5" maxlength="2000"
                          class="form-control @error('sinopsis') is-invalid @enderror">{{ old('sinopsis') }}</textarea>
                @error('sinopsis')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('libro.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    @endif
</div>
@endsection