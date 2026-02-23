<?php

namespace App\Http\Controllers;

use App\Models\section;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $sections = section::all();
        return view("sections.sections", compact("sections"));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
            'section_name' => 'required|unique:sections|max:255',
            'description' => 'required',
        ]);

        section::create([
            "section_name" => $request->section_name,
            "description" => $request->description,
            "created_by" => Auth()->user()->name
        ]);

            session()->flash("Add", "تم اضافه القسم بنجاح");
            return redirect("/sections");


    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\section  $section
     * @return \Illuminate\Http\Response
     */
    public function show(section $section)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\section  $section
     * @return \Illuminate\Http\Response
     */
    public function edit(section $section)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\section  $section
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {

        $exists = section::where("section_name", $request->edit_section_name)->where("id", "!=", $request->id)->exists();


        if(!$exists) {
            $section = section::findorFail($request->id);
            $section->update([
                "section_name" =>$request->edit_section_name,
                "description" => $request->edit_description
            ]);

            session("Edit", "تم تعديل القسم بنجاح");
            return redirect("/sections");
        } else {

            session()->flash("Error", "القسم مسجل مسبقا");
            return redirect("/sections");
        }


    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\section  $section
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request)
    {
        $id = $request->id;
        section::findorFail($id)->delete();
        session("Delete", "تم حذف القسم بنجاح");
        return redirect("/sections");
    }

}
