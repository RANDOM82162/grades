@extends('layout')

@section('content')
    <h2>Add Activity for {{ $subject->name }}</h2>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('activities.store', $subject) }}" method="POST">
        @csrf

        <label>Type of activity:</label>
        <input type="text" name="type" placeholder="Homework, Activity, Quick Test, Midterm..." value="{{ old('type') }}">

        <label>Grade:</label>
        <input type="number" step="0.01" name="grade" value="{{ old('grade') }}">

        <label>Date:</label>
        <input type="date" name="activity_date" value="{{ old('activity_date') }}">

        <label>Note (optional):</label>
        <textarea name="note">{{ old('note') }}</textarea>

        <button type="submit" class="btn btn-success">Save</button>
        <a href="{{ route('subjects.show', $subject) }}" class="btn">Back</a>
    </form>
@endsection