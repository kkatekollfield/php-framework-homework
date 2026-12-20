<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Group;

class GroupController extends Controller
{
    public function index()
        {
            $groups = Group::all();
            return view('groups.index', compact('groups'));
        }

    public function create()
        {
            return view('groups.create');
        }

    public function store(Request $request)
        {
            Group::create($request->validate([
                'title' => 'required|string',
                'start_from' => 'required|date',
                'is_active' => 'boolean',
            ]));
            return redirect()->route('groups.index');
        }

    public function show(Group $group)
        {
            $group->load('students');
            return view('groups.show', compact('group'));
        }
}
