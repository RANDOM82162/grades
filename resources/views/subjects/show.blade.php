@extends('layout')

@section('content')
    <h2>{{ $subject->name }}</h2>

    <p><strong>Teacher:</strong> {{ $subject->teacher }}</p>
    <p><strong>Description:</strong> {{ $subject->description }}</p>

    <a href="{{ route('activities.create', $subject) }}" class="btn btn-success">Add Activity</a>
    <a href="{{ route('subjects.index', $subject) }}" class="btn">Back</a>

    <h3 style="margin-top:20px;">Gradable Activities</h3>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Type</th>
                <th>Grade</th>
                <th>Date</th>
                <th>Note</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($subject->activities as $activity)
                <tr>
                    <td>{{ $activity->id }}</td>
                    <td>{{ $activity->type }}</td>
                    <td>{{ $activity->grade }}</td>
                    <td>{{ $activity->activity_date }}</td>
                    <td>{{ $activity->note }}</td>
                    <td>
                        <a href="{{ route('activities.edit', $activity) }}" class="btn btn-warning">Edit</a>

                        <form action="{{ route('activities.destroy', $activity) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Delete this activity?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No activities registered.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection