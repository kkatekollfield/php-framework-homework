<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Group;
use App\Models\Student;

class StudentController extends Controller
{
    public function create(Group $group)
        {
            return view('students.create', compact('group'));
        }

    public function store(Request $request, Group $group)
        {
            $group->students()->create($request->validate([
                'surname' => 'required|string',
                'name' => 'required|string',
            ]));
            return redirect()->route('groups.show', $group);
        }

    public function show(Group $group, Student $student)
        {
            return view('students.show', compact('group', 'student'));
        }
}
