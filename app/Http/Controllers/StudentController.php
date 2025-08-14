<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::all();
        return view('students.index', ["students" => $students]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $student = new Student($request->all());
        if ($student->save()) {
            return redirect()->route("students.index")->with("msg", "Student was created successfully");
        }
        return redirect()->route("students.index")->with("msg", "Student wasn't created");
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        return view('students.show', ["student" => $student]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        return view('students.edit', ["student" => $student]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        if ($student->update($request->all())) {
            return redirect()->route("students.index")->with("msg", "Student was updated successfully");
        }
        return redirect()->route("students.index")->with("msg", "Student updating failed");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        if ($student->delete()) {
            return redirect()->route("students.index")->with("msg", "Student was deleted successfully");
        }
        return redirect()->route("students.index")->with("msg", "Student deletion failed");
    }
}
