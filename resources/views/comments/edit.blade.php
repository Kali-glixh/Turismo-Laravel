@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Editar Comentario</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ route('comments.update', $comment) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <textarea name="text" class="form-control" rows="3">{{ old('text', $comment->text) }}</textarea>
        </div>
        <button class="btn btn-primary">Guardar</button>
        <a href="{{ route('vacations.show', $comment->vacation) }}" class="btn btn-secondary ms-2">Cancelar</a>
    </form>
</div>
@endsection