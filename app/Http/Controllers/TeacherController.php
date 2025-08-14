<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachers = Teacher::all();
         return view('teachers.index', ["teachers" => $teachers]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('teachers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $teacher = new Teacher($request->all());
        if ($teacher->save()) {
            return redirect()->route("teachers.index")->with("msg", "Teacher was created successfully");
        }
        return redirect()->route("teachers.index")->with("msg", "Teacher wasn't created");
    }

    /**
     * Display the specified resource.
     */
    public function show(Teacher $teacher)
    {
        return view('teachers.show', ["teacher" => $teacher]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Teacher $teacher)
    {
        return view('teachers.edit', ["teacher" => $teacher]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Teacher $teacher)
    {
        if ($teacher->update($request->all())) {
            return redirect()->route("teachers.index")->with("msg", "Classroom was updated successfully");
        }
        return redirect()->route("teachers.index")->with("msg", "Classroom updating failed");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Teacher $teacher)
    {
        if ($teacher->delete()) {
            return redirect()->route("teachers.index")->with("msg", "Classroom was deleted successfully");
        }
        return redirect()->route("teachers.index")->with("msg", "Classroom deletion failed");
    }
}
