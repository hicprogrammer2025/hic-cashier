<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\StudentSchoolYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class StudentController extends Controller
{
    public function getStudentsData(Request $request)
    {
        $students = Student::with('studentSchoolYears')->select(['id', 'student_number', 'first_name', 'last_name', 'middle_name', 'suffix', 'sex']);

        return datatables()->of($students)->make(true);
    }

    public function getStudentSchoolYears(Request $request)
    {
        $studentSchoolYears = StudentSchoolYear::where('student_id', $request->student_id)
            ->select([
                'id',
                'student_id',
                'program_id',
                'year_level_id',
                'academic_year',
                'semester',
                'total_units'
        ])->with('yearLevel', 'program', 'studentFees');

        return datatables()->of($studentSchoolYears)->make(true);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_number' => ['required'],
            'first_name'     => ['required'],
            'last_name'      => ['required'],
            'middle_name'    => ['nullable'],
            'suffix'         => ['nullable'],
            'sex'            => ['required'],
        ]);

        Student::create([
            'student_number' => $validated['student_number'],
            'first_name'     => $validated['first_name'],
            'last_name'      => $validated['last_name'],
            'middle_name'    => $validated['middle_name'],
            'suffix'         => $validated['suffix'],
            'sex'            => $validated['sex'],
        ]);

        return Redirect::to('/students');
    }

    public function update(Request $request)
    {

        $validated = $request->validate([
            'student_number' => ['required'],
            'first_name'     => ['required'],
            'last_name'      => ['required'],
            'middle_name'    => ['nullable'],
            'suffix'         => ['nullable'],
            'sex'            => ['required'],
        ]);

        Student::where('id', $request->id)->update([
            'student_number' => $validated['student_number'],
            'first_name'     => $validated['first_name'],
            'last_name'      => $validated['last_name'],
            'middle_name'    => $validated['middle_name'],
            'suffix'         => $validated['suffix'],
            'sex'            => $validated['sex'],
        ]);

        return Redirect::to('/students');
    }

    public function destroy(Request $request)
    {
        Student::destroy($request->id);
        return Redirect::to('/students');
    }
}
