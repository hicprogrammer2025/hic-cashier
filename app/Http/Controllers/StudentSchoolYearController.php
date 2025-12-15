<?php

namespace App\Http\Controllers;

use App\Models\Particular;
use App\Models\StudentSchoolYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class StudentSchoolYearController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id'    => ['required'],
            'program_id'    => ['required'],
            'year_level_id' => ['required'],
            'semester'      => ['required'],
            'academic_year' => ['required'],
            'total_units'   => ['required'],
        ]);

        StudentSchoolYear::create([
            'student_id'     => $validated['student_id'],
            'program_id'     => $validated['program_id'],
            'year_level_id'  => $validated['year_level_id'],
            'semester'       => $validated['semester'],
            'academic_year'  => $validated['academic_year'],
            'total_units'    => $validated['total_units'],
        ]);

        return Redirect::to('/students-info?id=' . $request->student_id);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\StudentSchoolYear  $studentSchoolYear
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, StudentSchoolYear $studentSchoolYear)
    {
        $validated = $request->validate([
            'id'            => ['required'],
            'student_id'    => ['required'],
            'program_id'    => ['required'],
            'year_level_id' => ['required'],
            'semester'      => ['required'],
            'academic_year' => ['required'],
            'total_units'   => ['required'],
        ]);

        StudentSchoolYear::where('id', $request->id)->update([
            'program_id'     => $validated['program_id'],
            'year_level_id'  => $validated['year_level_id'],
            'semester'       => $validated['semester'],
            'academic_year'  => $validated['academic_year'],
            'total_units'    => $validated['total_units'],
        ]);

        return Redirect::to('/students-info?id=' . $request->student_id);
    }

    public function destroy(Request $request)
    {
        StudentSchoolYear::destroy($request->id);
        return Redirect::to('/students-info?id=' . $request->student_id);
    }
}
