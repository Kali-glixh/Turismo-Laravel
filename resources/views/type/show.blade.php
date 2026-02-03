@extends('layouts.app')

@section('content')
    <h1>Type detail</h1>

    <p>Name: {{ $type->name }}</p>

    <a href="{{ route('types.index') }}">Back</a>
@endsection