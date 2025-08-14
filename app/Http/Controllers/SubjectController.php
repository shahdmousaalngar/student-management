<?php

namespace App\Http\Controllers;

use App\Models\Subject; 
use Illuminate\Http\Request;
class SubjectController extends Controller 
{
    public function index()
    {
        $subjects = Subject::all();
        return view('subjects.index', compact('subjects'));
    }



    /**
     * Show the form for creating a new resource.
     */

    public function create()

    {
         return view('subjects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $teacher = new Subjects($request->all());
        if ($teacher->save()) {
            return redirect()->route("subjects.index")->with("msg", "Subjects was created successfully");
        }
        return redirect()->route("subjects.index")->with("msg", "Subjects wasn't created");
    }

    /**
     * Display the specified resource.
     */
    public function show(Subject $subject)
    {
        return view('subjects.show', ["subjects" => $subjects]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Subject $subject)
    {
        return view('subjects.edit', ["subject" => $subject]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Subject $subject)
    {
        if ($subject->update($request->all())) {
            return redirect()->route("subjects.index")->with("msg", "Subject was updated successfully");
        }
        return redirect()->route("subjects.index")->with("msg", "Subject updating failed");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Subject $subject)
    {
        if ($subject->delete()) {
            return redirect()->route("subjects.index")->with("msg", "Subject was deleted successfully");
        }
        return redirect()->route("subjects.index")->with("msg", "Subject deletion failed");
    }
}
