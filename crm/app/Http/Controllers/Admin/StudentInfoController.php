<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Student;
use App\Models\StudentApplication;
use Mail,Hash,File,Auth,DB,Helper,Exception,Session,Redirect,Validator;
use Carbon\Carbon;
use App\Models\Notification;
use App\Models\NotificationUser;
use App\Imports\StudentImport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class StudentInfoController extends Controller
{
    //========================= User Member Funcations ========================//

    public function index() {
        // Get all students with 10 records per page
        $students = Student::orderBy('id', 'desc')->paginate(10);

        // Pass paginated data to view
        return view('admin.student_info.index', compact('students'));
    }

    public function show($id)
    {
        // Get the specific student by ID
        $student = Student::findOrFail($id);

        // Pass both single record and list to the view
        return view('admin.student_info.show', compact('student'));
    }

    public function update(Request $request)
    {
        // Validate fields (basic rules, adjust as per your needs)
        $validated = $request->validate([
            'sr_no'          => 'nullable',
            'course_name'    => 'nullable',
            'application_no' => 'nullable',
            'application_date' => 'nullable',
            'student_name'   => 'nullable',
            'category_name'  => 'nullable',
            'mbc_candidate'  => 'nullable',
            'disable'        => 'nullable',
            'minority'       => 'nullable',
            'minority_cast'  => 'nullable',
            'ews'            => 'nullable',
            'dob'            => 'nullable',
            'gender'         => 'nullable',
            'mobile'         => 'nullable',
            'father_name'    => 'nullable',
            'mother_name'    => 'nullable',
            'current_address'=> 'nullable',
            'current_state'  => 'nullable',
            'current_district'=> 'nullable',
            'current_tehsil' => 'nullable',
            'current_pincode'=> 'nullable',
            'permanent_address' => 'nullable',
            'permanent_state'=> 'nullable',
            'permanent_district'=> 'nullable',
            'permanent_pincode'=> 'nullable',
            'percentage'     => 'nullable',
            'merit_no'       => 'nullable',
            'seatcategory'   => 'nullable',
            'feefor'         => 'nullable',
            'total_fees'     => 'nullable',
            'token_no'       => 'nullable',
            'token_date'     => 'nullable',
            'seaction'       => 'nullable',
            'scholor_no'     => 'nullable',
            'compulsary_subject' => 'nullable',
            'final_subject'  => 'nullable',
            'subject_combination_1' => 'nullable',
            'subject_combination_2' => 'nullable',
            'subject_combination_3' => 'nullable',
            'subject_combination_4' => 'nullable',
            'subject_combination_5' => 'nullable',
            'subject_combination_6' => 'nullable',
            'subject_combination_7' => 'nullable',
            'bpl'            => 'nullable',
            'willingness_to_join_professional_course' => 'nullable',
            '12th_percentage'=> 'nullable',
            'ydc'            => 'nullable',
            'ncc'            => 'nullable',
            'nss'            => 'nullable',
            'rover_rengering'=> 'nullable',
            'human_right_cell'=> 'nullable',
            'women_cell'     => 'nullable',
            'email'          => 'nullable',
            'roll_no'        => 'nullable',
            'pass_year'      => 'nullable',
            'total_marks'    => 'nullable',
            'obtain_marks'   => 'nullable',
            'board'          => 'nullable',
            'class'          => 'nullable',
        ]);

        // Find student
        $student = Student::findOrFail($request->student_id);

        // Update record
        $student->update($validated);

        return redirect()->back()->with('success', 'Student updated successfully.');
    }



    public function search(Request $request)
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

        return view('admin.student_info.search', compact('students'));
    }


    public function import()
    {
        // Pass both single record and list to the view
        return view('admin.student_info.import');
    }

    public function downloadSample()
    {
        $headers = [
            'A'  => 'sr_no',
            'B'  => 'course_name',
            'C'  => 'application_no',
            'D'  => 'application_date',
            'E'  => 'student_name',
            'F'  => 'category_name',
            'G'  => 'mbc_candidate',
            'H'  => 'disable',
            'I'  => 'minority',
            'J'  => 'minority_cast',
            'K'  => 'ews',
            'L'  => 'dob',
            'M'  => 'gender',
            'N'  => 'mobile',
            'O'  => 'father_name',
            'P'  => 'mother_name',
            'Q'  => 'current_address',
            'R'  => 'current_state',
            'S'  => 'current_district',
            'T'  => 'current_tehsil',
            'U'  => 'current_pincode',
            'V'  => 'permanent_address',
            'W'  => 'permanent_state',
            'X'  => 'permanent_district',
            'Y'  => 'permanent_pincode',
            'Z'  => 'percentage',
            'AA' => 'merit_no',
            'AB' => 'seatcategory',
            'AC' => 'feefor',
            'AD' => 'total_fees',
            'AE' => 'token_no',
            'AF' => 'token_date',
            'AG' => 'seaction',
            'AH' => 'scholor_no',
            'AI' => 'compulsary_subject',
            'AJ' => 'final_subject',
            'AK' => 'subject_combination_1',
            'AL' => 'subject_combination_2',
            'AM' => 'subject_combination_3',
            'AN' => 'subject_combination_4',
            'AO' => 'subject_combination_5',
            'AP' => 'subject_combination_6',
            'AQ' => 'subject_combination_7',
            'AR' => 'bpl',
            'AS' => 'willingness_to_join_professional_course',
            'AT' => '12th_percentage',
            'AU' => 'ydc',
            'AV' => 'ncc',
            'AW' => 'nss',
            'AX' => 'rover_rengering',
            'AY' => 'human_right_cell',
            'AZ' => 'women_cell',
            'BA' => 'email',
            'BB' => 'roll_no',
            'BC' => 'pass_year',
            'BD' => 'total_marks',
            'BE' => 'obtain_marks',
            'BF' => 'board',
            'BG' => 'class',
        ];

        $sampleRow = [
            'A'  => '1',
            'B'  => 'B.A. Part I',
            'C'  => 'APP2026001',
            'D'  => '2026-07-01',
            'E'  => 'RAHUL SHARMA',
            'F'  => 'GEN',
            'G'  => 'No',
            'H'  => 'No',
            'I'  => 'No',
            'J'  => '',
            'K'  => 'No',
            'L'  => '2004-05-15',
            'M'  => 'Male',
            'N'  => '9876543210',
            'O'  => 'RAMESH SHARMA',
            'P'  => 'SUNITA DEVI',
            'Q'  => 'Banswara Road, Pratapgarh',
            'R'  => 'Rajasthan',
            'S'  => 'Pratapgarh',
            'T'  => 'Pratapgarh',
            'U'  => '312605',
            'V'  => 'Banswara Road, Pratapgarh',
            'W'  => 'Rajasthan',
            'X'  => 'Pratapgarh',
            'Y'  => '312605',
            'Z'  => '78.50',
            'AA' => '12',
            'AB' => 'GEN',
            'AC' => 'Regular',
            'AD' => '1200',
            'AE' => 'TKN001',
            'AF' => '2026-07-02',
            'AG' => 'A',
            'AH' => 'SCH001',
            'AI' => 'General Hindi',
            'AJ' => 'Hindi Literature',
            'AK' => 'Hindi Literature',
            'AL' => 'History',
            'AM' => 'Political Science',
            'AN' => '',
            'AO' => '',
            'AP' => '',
            'AQ' => '',
            'AR' => 'No',
            'AS' => 'No',
            'AT' => '78.50',
            'AU' => 'No',
            'AV' => 'No',
            'AW' => 'No',
            'AX' => 'No',
            'AY' => 'No',
            'AZ' => 'No',
            'BA' => 'rahul@example.com',
            'BB' => '2026001',
            'BC' => '2026-27',
            'BD' => '500',
            'BE' => '392',
            'BF' => 'RBSE',
            'BG' => 'B.A. Part I',
        ];

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Students');

        foreach ($headers as $col => $title) {
            $sheet->setCellValue($col . '1', $title);
            $sheet->setCellValue($col . '2', $sampleRow[$col] ?? '');
        }
        $sheet->getStyle('A1:BG1')->getFont()->setBold(true);

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, 'student_import_sample.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }


    public function importpost(Request $request)
    {
        // ✅ Step 1: Validate file
        $request->validate([
            'import_data' => 'required|mimes:xlsx,xls|max:5120', // 5MB limit
        ]);

        // ✅ Step 2: Load Excel file
        $file = $request->file('import_data')->getRealPath();
        $spreadsheet = IOFactory::load($file);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, true);

        // ✅ Step 3: Loop rows (skip heading row 1)
        foreach ($rows as $index => $row) {
            if ($index == 1) continue;

            // ✅ Step 4: Insert into DB
            Student::create([
                'sr_no'                               => $row['A'],
                'course_name'                          => $row['B'],
                'application_no'                       => $row['C'],
                'application_date'                     => $row['D'],
                'student_name'                         => $row['E'],
                'category_name'                        => $row['F'],
                'mbc_candidate'                        => $row['G'],
                'disable'                              => $row['H'],
                'minority'                             => $row['I'],
                'minority_cast'                        => $row['J'],
                'ews'                                  => $row['K'],
                'dob'                                  => $row['L'],
                'gender'                               => $row['M'],
                'mobile'                               => $row['N'],
                'father_name'                          => $row['O'],
                'mother_name'                          => $row['P'],
                'current_address'                      => $row['Q'],
                'current_state'                        => $row['R'],
                'current_district'                     => $row['S'],
                'current_tehsil'                       => $row['T'],
                'current_pincode'                      => $row['U'],
                'permanent_address'                    => $row['V'],
                'permanent_state'                      => $row['W'],
                'permanent_district'                   => $row['X'],
                'permanent_pincode'                    => $row['Y'],
                'percentage'                           => $row['Z'],
                'merit_no'                             => $row['AA'],
                'seatcategory'                         => $row['AB'],
                'feefor'                               => $row['AC'],
                'total_fees'                           => $row['AD'],
                'token_no'                             => $row['AE'],
                'token_date'                           => $row['AF'],
                'seaction'                             => $row['AG'],
                'scholor_no'                           => $row['AH'],
                'compulsary_subject'                   => $row['AI'],
                'final_subject'                        => $row['AJ'],
                'subject_combination_1'                => $row['AK'],
                'subject_combination_2'                => $row['AL'],
                'subject_combination_3'                => $row['AM'],
                'subject_combination_4'                => $row['AN'],
                'subject_combination_5'                => $row['AO'],
                'subject_combination_6'                => $row['AP'],
                'subject_combination_7'                => $row['AQ'],
                'bpl'                                  => $row['AR'],
                'willingness_to_join_professional_course' => $row['AS'],
                '12th_percentage'                      => $row['AT'],
                'ydc'                                  => $row['AU'],
                'ncc'                                  => $row['AV'],
                'nss'                                  => $row['AW'],
                'rover_rengering'                      => $row['AX'],
                'human_right_cell'                     => $row['AY'],
                'women_cell'                           => $row['AZ'],
                'email'                                => $row['BA'],
                'roll_no'                              => $row['BB'],
                'pass_year'                            => $row['BC'],
                'total_marks'                          => $row['BD'],
                'obtain_marks'                         => $row['BE'],
                'board'                                => $row['BF'],
                'class'                                => $row['BG'],
            ]);
        }

        return back()->with('success', 'Students imported successfully!');
    }
    public function generateCC(Request $request)
    {
        $student = null;
        $application = null;

        if ($request->filled('application_id')) {
            $application = StudentApplication::findOrFail($request->application_id);
        }

        if ($request->filled('student_id')) {
            $student = Student::find($request->student_id);
        } elseif (!$student && $application && $application->application_no) {
            $student = Student::where('application_no', $application->application_no)->first();
        }

        if (!$student && !$application) {
            abort(404, 'Student or application record not found.');
        }

        // Generate sequential dynamic 6-digit certificate number
        $ccCount = StudentApplication::whereNotNull('cc_cretifacate')->count();
        $uniqueNumber = str_pad($ccCount + 1, 6, '0', STR_PAD_LEFT);

        $data = [
            'student' => $student,
            'application' => $application,
            'certificate_number' => $uniqueNumber,
            'certificate_type' => 'CC',
        ];

        $this->ensureFontDirectory();

        $pdf = Pdf::loadView('admin.student_info.cc_template', $data)
            ->setOption([
                'isFontSubsettingEnabled' => true,
                'isHtml5ParserEnabled'    => true,
            ])
            ->setPaper('a4', 'portrait');

        $rawName = $student->student_name ?? $application->candidate_name ?? 'Student';
        $safeName = preg_replace('/[^A-Za-z0-9_-]/', '_', $rawName);
        $filename = 'CC_' . $safeName . '_' . $uniqueNumber . '.pdf';

        $path = public_path('uploads/documents');
        if (!File::isDirectory($path)) {
            File::makeDirectory($path, 0777, true, true);
        }

        $pdf->save($path . '/' . $filename);
        $fileUrl = asset('public/uploads/documents/' . $filename);

        if ($application) {
            $application->update([
                'cc_cretifacate' => $fileUrl,
                'updated_at'     => now(),
            ]);
        } else {
            StudentApplication::updateOrCreate(
                ['application_no' => $student->application_no],
                [
                    'candidate_name' => $student->student_name,
                    'mobile'         => $student->mobile,
                    'father_name'    => $student->father_name,
                    'mother_name'    => $student->mother_name,
                    'dob'            => $student->dob,
                    'cc_cretifacate' => $fileUrl,
                    'updated_at'     => now(),
                ]
            );
        }

        return $pdf->download($filename);
    }

    public function generateTC(Request $request)
    {
        $student = null;
        $application = null;

        if ($request->filled('application_id')) {
            $application = StudentApplication::findOrFail($request->application_id);
        }

        if ($request->filled('student_id')) {
            $student = Student::find($request->student_id);
        } elseif (!$student && $application && $application->application_no) {
            $student = Student::where('application_no', $application->application_no)->first();
        }

        if (!$student && !$application) {
            abort(404, 'Student or application record not found.');
        }

        // Reuse existing TC serial/enrollment if already generated, else assign next
        if ($application && $application->tc_serial_no) {
            $nextSerial = (int) $application->tc_serial_no;
        } else {
            $lastSerial = (int) StudentApplication::max('tc_serial_no');
            $nextSerial = $lastSerial > 0 ? $lastSerial + 1 : 1;
        }
        $serialNumber = str_pad($nextSerial, 6, '0', STR_PAD_LEFT);

        if ($application && $application->enrollment_no) {
            $enrollmentNo = $application->enrollment_no;
        } else {
            $lastEnroll = StudentApplication::max('enrollment_no');
            $nextEnroll = $lastEnroll ? intval(substr($lastEnroll, 2)) + 1 : 1;
            $enrollmentNo = 'EN' . str_pad($nextEnroll, 6, '0', STR_PAD_LEFT);
        }

        $data = [
            'student'            => $student,
            'application'        => $application,
            'certificate_number' => $serialNumber,
            'enrollment_number'  => $enrollmentNo,
            'certificate_type'   => 'TC',
        ];

        $this->ensureFontDirectory();

        $pdf = Pdf::loadView('admin.student_info.tc_template', $data)
            ->setOption([
                'isFontSubsettingEnabled' => true,
                'isHtml5ParserEnabled'    => true,
            ])
            ->setPaper('a4', 'portrait');

        $rawName = $student->student_name ?? $application->candidate_name ?? 'Student';
        $safeName = preg_replace('/[^A-Za-z0-9_-]/', '_', $rawName);
        $filename = 'TC_' . $safeName . '_' . $serialNumber . '.pdf';

        $path = public_path('uploads/documents');
        if (!File::isDirectory($path)) {
            File::makeDirectory($path, 0777, true, true);
        }

        $pdf->save($path . '/' . $filename);
        $fileUrl = asset('public/uploads/documents/' . $filename);

        if ($application) {
            $application->update([
                'tc_cartificate' => $fileUrl,
                'tc_serial_no'   => $nextSerial,
                'enrollment_no'  => $enrollmentNo,
                'updated_at'     => now(),
            ]);
        } else {
            StudentApplication::updateOrCreate(
                ['application_no' => $student->application_no],
                [
                    'candidate_name' => $student->student_name,
                    'mobile'         => $student->mobile,
                    'father_name'    => $student->father_name,
                    'mother_name'    => $student->mother_name,
                    'dob'            => $student->dob,
                    'tc_cartificate' => $fileUrl,
                    'tc_serial_no'   => $nextSerial,
                    'enrollment_no'  => $enrollmentNo,
                    'updated_at'     => now(),
                ]
            );
        }

        return $pdf->download($filename);
    }

   public function studentApplicationList()
    {
        $applications = DB::table('student_application as sa')
            ->leftJoin('students as s', function ($join) {
                $join->on(DB::raw('TRIM(LOWER(sa.mobile))'), '=', DB::raw('TRIM(LOWER(s.mobile))'))
                    ->on(DB::raw('TRIM(LOWER(sa.father_name))'), '=', DB::raw('TRIM(LOWER(s.father_name))'))
                    ->on(DB::raw('TRIM(LOWER(sa.mother_name))'), '=', DB::raw('TRIM(LOWER(s.mother_name))'))
                    ->on(DB::raw('TRIM(LOWER(sa.application_no))'), '=', DB::raw('TRIM(LOWER(s.application_no))'));
            })
            ->select(
                'sa.*',
                's.id as student_id',
                DB::raw('CASE WHEN s.id IS NOT NULL THEN 1 ELSE 0 END as link')
            )
            ->orderBy('sa.id', 'desc')
            ->get();

        return view('admin.student_info.student_application_list', compact('applications'));
    }

    public function updateDocumentStatus(Request $request)
    {
        $validated = $request->validate([
            'application_id'     => 'required|integer|exists:student_application,id',
            'status_cartifacate' => 'required|in:0,1,2',
        ]);

        StudentApplication::where('id', $validated['application_id'])->update([
            'status_cartifacate' => $validated['status_cartifacate'],
            'updated_at'         => now(),
        ]);

        return redirect()->back()->with('success', 'Document status updated successfully.');
    }

    /**
     * Ensure DomPDF's storage/fonts directory exists and remove stale cross-platform font cache.
     */
    private function ensureFontDirectory(): void
    {
        $fontDir = storage_path('fonts');
        if (!File::isDirectory($fontDir)) {
            File::makeDirectory($fontDir, 0775, true, true);
        }

        $installedJson = $fontDir . DIRECTORY_SEPARATOR . 'installed-fonts.json';
        if (File::exists($installedJson)) {
            $contents = File::get($installedJson);
            // Clear stale Windows paths when running on Linux or vice versa
            if (DIRECTORY_SEPARATOR === '/' && str_contains($contents, ':\\')) {
                File::delete($installedJson);
            }
        }
    }
}
