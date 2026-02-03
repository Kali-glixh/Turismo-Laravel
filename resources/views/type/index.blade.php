@extends('layouts.app')

@section('content')
    <h1>Types</h1>
    <a href="{{ route('types.create') }}">Create new type</a>
    <ul>
        @foreach ($types as $type)
            <li>
                {{ $type->name }}
                <a href="{{ route('types.show', $type) }}">View</a>
                <a href="{{ route('types.edit', $type) }}">Edit</a>

                <form action="{{ route('types.destroy', $type) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </li>
        @endforeach
    </ul>
@endsection