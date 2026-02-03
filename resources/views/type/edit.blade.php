@extends('layouts.app')

@section('content')
    <h1>Edit Type</h1>

    <form method="POST" action="{{ route('types.update', $type) }}">
        @csrf
        @method('PUT')
        
        <label>Name</label>
        <input type="text" name="name" value="{{ $type->name }}">

        <button type="submit">Update</button>
    </form>
@endsection