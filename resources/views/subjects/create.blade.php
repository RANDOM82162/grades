@extends('layout')

@section('content')
    <h2>Add Subject</h2>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('subjects.store') }}" method="POST">
        @csrf

        <label>Subject name:</label>
        <input type="text" name="name" value="{{ old('name') }}">

        <label>Teacher:</label>
        <input type="text" name="teacher" value="{{ old('teacher') }}">

        <label>Description:</label>
        <textarea name="description">{{ old('description') }}</textarea>

        <button type="submit" class="btn btn-success">Save</button>
        <a href="{{ route('subjects.index') }}" class="btn">Back</a>
    </form>
@endsection