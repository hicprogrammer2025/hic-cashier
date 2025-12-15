<?php

namespace App\Http\Controllers;

use App\Models\Particular;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class ParticularController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $particulars = Particular::where('student_school_year_id', $request->student_school_year_id)
            ->select([
                'id',
                'name',
                'student_school_year_id',
                'payment_completed_at',
                'or_number',
                'amount',
            ]);

        return datatables()->of($particulars)->make(true);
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

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'particular_name'        => ['required'],
            'student_school_year_id' => ['required'],
            'payment_completed_at'   => ['required'],
            'or_number'              => ['required'],
            'amount'                 => ['required'],
        ]);

        Particular::create([
            'name'                      => $validated['particular_name'],
            'student_school_year_id'    => $validated['student_school_year_id'],
            'payment_completed_at'      => $validated['payment_completed_at'],
            'or_number'                 => $validated['or_number'],
            'amount'                    => $validated['amount'],
        ]);

        return Redirect::to('/students-balance?id=' . $request->student_school_year_id);
    }

    public function destroy(Request $request)
    {
        Particular::where('id', $request->particular_id)
            ->where('student_school_year_id', $request->student_school_year_id)
            ->delete();

        return Redirect::to('/students-balance?id=' . $request->student_school_year_id);
    }
}
