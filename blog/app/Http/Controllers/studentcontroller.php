<?php

namespace App\Http\Controllers;

use App\Models\student;
use Illuminate\Http\Request;

class studentcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $student = Student::orderBy('id', 'desc')->paginate(10);
       return view("layouts.student",compact("student"));
    }

    public function store(Request $request)
    {
        $sanjay= $request->all();
       $student = student::create($sanjay);

       return redirect()->route("liststudent")->with("success","student added syccessfuly");
    }

    public function show($id)
    {
        $student = student::find($id);
        return view("layouts.student",compact(""));
    }
}

