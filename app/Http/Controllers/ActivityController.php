<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Subject;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function create(Subject $subject)
    {
        return view('activities.create', compact('subject'));
    }

    public function store(Request $request, Subject $subject)
    {
        $request->validate([
            'type' => 'required|string|max:255',
            'grade' => 'required|numeric|min:0|max:100',
            'activity_date' => 'required|date',
            'note' => 'nullable|string',
        ]);

        $subject->activities()->create($request->all());

        return redirect()->route('subjects.show', $subject)
            ->with('success', 'Activity added successfully.');
    }

    public function edit(Activity $activity)
    {
        return view('activities.edit', compact('activity'));
    }

    public function update(Request $request, Activity $activity)
    {
        $request->validate([
            'type' => 'required|string|max:255',
            'grade' => 'required|numeric|min:0|max:100',
            'activity_date' => 'required|date',
            'note' => 'nullable|string',
        ]);

        $activity->update($request->all());

        return redirect()->route('subjects.show', $activity->subject_id)
            ->with('success', 'Activity updated successfully.');
    }

    public function destroy(Activity $activity)
    {
        $subjectId = $activity->subject_id;
        $activity->delete();

        return redirect()->route('subjects.show', $subjectId)
            ->with('success', 'Activity deleted successfully.');
    }
}