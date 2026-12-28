<?php

namespace App\Http\Controllers\Web;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Student;
use App\Models\StudentApplication;
use Mail,Hash,File,Auth,DB,Helper,Exception,Session,Redirect,Validator;
use Carbon\Carbon;
use App\Models\Notification;
use App\Models\NotificationUser;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class HomeController extends Controller
{
    public function index()
    {
        return view('web.home.index');
    }

    public function submitStudent(Request $request)
    {
        $request->validate([
            'candidate_name' => 'required|string|max:255',
            'enrollment_no'  => 'nullable|string|max:255',
            'start_year'     => 'nullable|digits:4|integer|min:1950|max:2100',
            'end_year'       => 'nullable|digits:4|integer|min:1950|max:2100',
        ]);

        if ($request->filled('start_year') && $request->filled('end_year') && (int) $request->end_year < (int) $request->start_year) {
            return redirect()->back()->withInput()->withErrors(['end_year' => 'End year must be greater than or equal to start year.']);
        }

        //dd($request->document_type);
        // ✅ Ensure folder exists
        if (!Storage::disk('public')->exists('student_docs')) {
            Storage::disk('public')->makeDirectory('student_docs');
        }

        // ✅ Store files
        $aadharPath   = $request->file('aadhar_card')->store('student_docs', 'public');
        $marksheetPath = $request->file('marksheet')->store('student_docs', 'public');
        $marksheetOnePath = $request->file('marksheetone')->store('student_docs', 'public');
        $marksheetTwoPath = $request->file('marksheettwo')->store('student_docs', 'public');
        if($request->hasFile('marksheetthree')){
            $marksheetThreePath = $request->file('marksheetthree')->store('student_docs', 'public');
        } else {
            $marksheetThreePath = null;

        }

        if($request->hasFile('marksheetfour')){
            $marksheetFourPath = $request->file('marksheetfour')->store('student_docs', 'public');
        } else {
            $marksheetFourPath = null;

        }
        //$marksheetThreePath = $request->file('marksheetthree')->store('student_docs', 'public');
        //$marksheetFourPath = $request->file('marksheetfour')->store('student_docs', 'public');

        $aadharUrl   = asset('storage/' . $aadharPath);
        $marksheetUrl = asset('storage/' . $marksheetPath);
        $marksheetOneUrl = asset('storage/' . $marksheetOnePath);
        $marksheetTwoUrl = asset('storage/' . $marksheetTwoPath);
        if($marksheetThreePath){
            $marksheetThreeUrl = asset('storage/' . $marksheetThreePath);
        } else {
            $marksheetThreeUrl = null;
        }
        if($marksheetFourPath){
            $marksheetFourUrl = asset('storage/' . $marksheetFourPath);
        } else {
            $marksheetFourUrl = null;
        }

        // ✅ Generate unique application_request_id
        $applicationRequestId = strtoupper('APP-' . uniqid() . '-' . rand(1000, 9999));
        // OR use: $applicationRequestId = Str::uuid();

        // ✅ Save in DB
        StudentApplication::create([
            'application_request_id' => $applicationRequestId,
            'application_no'         => $request->application_no,
            'candidate_name'         => $request->candidate_name,
            'mobile'                 => $request->mobile,
            'father_name'            => $request->father_name,
            'mother_name'            => $request->mother_name,
            'dob'                    => $request->dob,
            'enrollment_no'          => $request->filled('enrollment_no') ? trim((string) $request->enrollment_no) : null,
            'start_year'             => $request->filled('start_year') ? trim((string) $request->start_year) : null,
            'end_year'               => $request->filled('end_year') ? trim((string) $request->end_year) : null,
            'document_type'          => $request->document_type,
            'aadhar_card'            => $aadharUrl,
            'marksheet'              => $marksheetUrl,
            'marksheet'              => $marksheetUrl,
            'marksheetone'           => $marksheetOneUrl,
            'marksheettwo'          => $marksheetTwoUrl,
            'marksheetthree'        => $marksheetThreeUrl,
            'marksheetfour'        => $marksheetFourUrl,
        ]);

        return redirect()->back()->with('success', 'Student application submitted successfully.');
    }


    public function searchStudent(Request $request)
    {
        $students = null;

        $application_no = trim((string) $request->input('application_no', ''));
        $mobile = trim((string) $request->input('mobile', ''));
        $father_name = trim((string) $request->input('father_name', ''));
        $dob = trim((string) $request->input('dob', ''));

        if ($application_no !== '' || $mobile !== '') {
            $query = Student::query();

            if ($application_no !== '' && $mobile !== '' && $father_name !== '' && $dob !== '') {
                $query->where(function ($q) use ($application_no, $mobile, $father_name, $dob) {
                    $q->where('application_no', $application_no)
                      ->Where('mobile', $mobile)
                      ->Where('father_name', $father_name);
                });
            } elseif ($application_no !== '') {
                $query->where('application_no', $application_no);
            } elseif ($mobile !== '') {
                $query->where('mobile', $mobile);
            }

            $students = $query->orderBy('id', 'desc')->paginate(10)->appends($request->only(['application_no', 'mobile']));
        }

        return view('web.home.index', compact('students'));
    }

    public function show($id)
    {
        // Get the specific student by ID
        $student = Student::findOrFail($id);

        // Pass both single record and list to the view
        return view('web.home.show', compact('student'));
    }
}
