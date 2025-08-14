<?php

namespace App\Http\Controllers;

use App\Models\Classroom;

use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $classrooms = Classroom::all();
        return view('classrooms.index', ["classrooms" => $classrooms]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('classrooms.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $classroom = new Classroom($request->all());
        if ($classroom->save()) {
            return redirect()->route("classrooms.index")->with("msg", "Classroom was created successfully");
        }
        return redirect()->route("classrooms.index")->with("msg", "Classroom wasn't created");
    }

    /**
     * Display the specified resource.
     */
    public function show(Classroom $classroom)
    {
        return view('classrooms.show', ["classroom" => $classroom]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Classroom $classroom)
    {
        return view('classrooms.edit', ["classroom" => $classroom]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Classroom $classroom)
    {
        if ($classroom->update($request->all())) {
            return redirect()->route("classrooms.index")->with("msg", "Classroom was updated successfully");
        }
        return redirect()->route("clasrooms.index")->with("msg", "Classroom updating failed");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Classroom $classroom)
    {
        if ($classroom->delete()) {
            return redirect()->route("classrooms.index")->with("msg", "Classroom was deleted successfully");
        }
        return redirect()->route("classrooms.index")->with("msg", "Classroom deletion failed");
    }
}
