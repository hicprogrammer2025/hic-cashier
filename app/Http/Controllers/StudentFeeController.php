<?php

namespace App\Http\Controllers;

use App\Models\BackAccount;
use App\Models\StudentDiscount;
use App\Models\StudentFee;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class StudentFeeController extends Controller
{

    public function store(Request $request)
    {
        $fees = $request->fees;
        $discounts = $request->discounts;
        $school_year_id = $request->school_year_id;

        foreach($fees as $fee) {
            StudentFee::updateOrCreate(
                [
                    'student_school_year_id' => $school_year_id,
                    'fee_id' => $fee['fee_id'],
                ],
                [
                    'amount'              => $this->removeComma($fee['amount']),
                    'payment_description' => $fee['description'] ?? null
                ]
            );
        }

        $exemptedDiscountIdForDeletion = [];

        foreach($discounts as $discount) {

            $isValuesAreDefined = isset($discount['discount_id']) && isset($discount['amount']);

            if($isValuesAreDefined) {

                $amount = $this->removeComma($discount['amount']);

                if(((int) $discount['discount_id']) === 4 && $amount === 0) {
                    StudentDiscount::where('discount_id', 4)
                        ->where('student_school_year_id', $school_year_id)
                        ->delete();
                } else {
                    StudentDiscount::updateOrCreate(
                        [
                            'student_school_year_id' => $school_year_id,
                            'discount_id'            => $discount['discount_id'],
                        ],
                        [
                            'amount'               => $amount,
                            'discount_description' => $discount['description'] ?? null
                        ]
                    );
                    array_push($exemptedDiscountIdForDeletion, $discount['discount_id']);
                }




            }
        }

        StudentDiscount::where('student_school_year_id', $school_year_id)
            ->whereNotIn('discount_id', $exemptedDiscountIdForDeletion)
            ->delete();

        return Redirect::to('/students-balance?id=' . $school_year_id);
    }

    public function downloadAssessmentSlip(Request $request)
    {
        ini_set('max_execution_time', 300);
        ob_start();
        $pdf = Pdf::loadView('pdf.assessment', [
            'department'    => 'COLLEGE DEPARTMENT',
            'last_name'     => $request->last_name,
            'first_name'    => $request->first_name,
            'program'       => $request->program,
            'yearLevel'     => $request->yearLevel,
            'semester'      => $request->semester,
            'academic_year' => $request->academic_year,
            'accounts_for'  => $request->accounts_for,
            'amount'        =>  'PHP        ' . number_format($request->amount, 2, '.', ',')
        ]);
        ob_end_clean();
        ini_restore('max_execution_time');
        $semester = $request->semester === 'SUMMER' ? $request->semester : ($request->semester . '_' . 'SEMESTER');
        $fileName = $request->program . '_' . $semester . '_' . $request->academic_year . '_' . $request->last_name . '_' . $request->first_name;
        return $pdf->download($fileName . '.pdf');
    }

    public function backAccountCreateOrUpdate(Request $request) {

        $validated = $request->validate([
            'student_school_year_id' => ['required'],
            'amount' => ['required'],
        ]);

        BackAccount::updateOrCreate([
            'student_school_year_id' => $validated['student_school_year_id'],
        ],[
            'student_school_year_id' => $validated['student_school_year_id'],
            'amount'                 => $this->removeComma($validated['amount']),
        ]);

        return Redirect::to('/students-balance?id=' . $validated['student_school_year_id']);
    }

    public function backAccountDelete(Request $request)
    {
        BackAccount::where('id', $request->back_account_id)
            ->where('student_school_year_id', $request->student_school_year_id)
            ->delete();

        return Redirect::to('/students-balance?id=' . $request->student_school_year_id);
    }

    private function removeComma($value)
    {
        return (int) str_replace(",", "", $value);
    }
}
