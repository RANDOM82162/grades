@extends('layout')

@section('content')
    <h2>Edit Subject</h2>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('subjects.update', $subject) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Subject name:</label>
        <input type="text" name="name" value="{{ old('name', $subject->name) }}">

        <label>Teacher:</label>
        <input type="text" name="teacher" value="{{ old('teacher', $subject->teacher) }}">

        <label>Description:</label>
        <textarea name="description">{{ old('description', $subject->description) }}</textarea>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('subjects.index') }}" class="btn">Back</a>
    </form>
@endsection