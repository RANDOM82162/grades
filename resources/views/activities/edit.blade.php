@extends('layout')

@section('content')
    <h2>Edit Activity</h2>

    @if ($errors->any())
        <div style="color:red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('activities.update', $activity) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Type of activity:</label>
        <input type="text" name="type" value="{{ old('type', $activity->type) }}">

        <label>Grade:</label>
        <input type="number" step="0.01" name="grade" value="{{ old('grade', $activity->grade) }}">

        <label>Date:</label>
        <input type="date" name="activity_date" value="{{ old('activity_date', $activity->activity_date) }}">

        <label>Note:</label>
        <textarea name="note">{{ old('note', $activity->note) }}</textarea>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('subjects.show', $activity->subject_id) }}" class="btn">Back</a>
    </form>
@endsection