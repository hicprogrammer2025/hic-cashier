<?php

use App\Http\Controllers\ParticularController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentFeeController;
use App\Http\Controllers\StudentSchoolYearController;
use App\Models\BackAccount;
use App\Models\Program;
use App\Models\Student;
use App\Models\StudentDiscount;
use App\Models\StudentFee;
use App\Models\StudentSchoolYear;
use App\Models\YearLevel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});



Route::group(['middleware' => ['auth', 'verified']], function() {
    Route::get('/dashboard', function () {  return view('dashboard'); })->name('dashboard');
    Route::get('/students', function () {  return view('students'); })->name('students');

    Route::get('/students-info', function (Request $request) {
        $student = Student::find($request->id);
        $programs = Program::all();
        $yearLevels = YearLevel::all();
        return view('student-show', compact('student', 'programs', 'yearLevels'));
    })->name('students.show');

    Route::get('/students-balance', function (Request $request) {

        $studentSchoolYear = StudentSchoolYear::with('student', 'program', 'yearLevel')
            ->where('id', $request->id)
            ->first();
        $schoolYearId = $request->id;

        $studentFees = StudentFee::where('student_school_year_id', $schoolYearId)
            ->select('fee_id', 'amount', 'payment_description')
            ->get();

        $studentDiscounts = StudentDiscount::where('student_school_year_id', $schoolYearId)
            ->select('discount_id', 'amount', 'discount_description')
            ->get();

        $backAccount = BackAccount::where('student_school_year_id', $schoolYearId)->first();

        return view('student-balance', compact(
            'studentSchoolYear',
            'schoolYearId',
            'studentFees',
            'studentDiscounts',
            'backAccount'
        ));

    })->name('students.balance');

    Route::post('back-account-create', [StudentFeeController::class, 'backAccountCreateOrUpdate'])->name('back-account.create');
    Route::put('back-account-update', [StudentFeeController::class, 'backAccountCreateOrUpdate'])->name('back-account.update');
    Route::delete('back-account-delete', [StudentFeeController::class, 'backAccountDelete'])->name('back-account.delete');

    Route::get('download-assessment-slip', [StudentFeeController::class, 'downloadAssessmentSlip'])->name('download.assessment-slip');
    Route::get('/students-particular', [ParticularController::class, 'index'])->name('students.particular');
    Route::post('particular-create', [ParticularController::class, 'store'])->name('particular.create');
    Route::delete('particular-delete', [ParticularController::class, 'destroy'])->name('particular.delete');
    Route::post('/student-fee', [StudentFeeController::class, 'store'])->name('student-fee.store');
    Route::get('/students-data', [StudentController::class, 'getStudentsData'])->name('students.data');
    Route::get('/students/school-years', [StudentController::class, 'getStudentSchoolYears'])->name('students.school-years');
    Route::post('/students/create', [StudentController::class, 'store'])->name('students.create');
    Route::put('/students/update', [StudentController::class, 'update'])->name('students.update');
    Route::post('/student-school-year-create', [StudentSchoolYearController::class, 'store'])->name('student-school-year.create');
    Route::put('/students-school-year-update', [StudentSchoolYearController::class, 'update'])->name('student-school-year.update');
    Route::delete('/students-school-year-delete', [StudentSchoolYearController::class, 'destroy'])->name('student-school-year.delete');
    Route::delete('/students/delete', [StudentController::class, 'destroy'])->name('students.delete');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
