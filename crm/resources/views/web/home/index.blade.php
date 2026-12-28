@extends('web.layouts.app')
@section('title', 'Student Details')
@section('header', 'Student Info')
@section('subheader', 'Add your details below')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        {{-- ✅ Success message --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- ✅ Error messages --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="card shadow card-custom">
            <div class="card-body">
                <form action="{{ route('submit.student') }}" method="post" class="row g-3 align-items-center" enctype="multipart/form-data">
                    @csrf

                    {{-- Candidate Name --}}
                    <div class="col-md-12">
                        <label for="candidate_name" class="form-label fw-bold small text-muted">CANDIDATE NAME <span class="text-danger">*</span></label>
                        <input type="text" id="candidate_name" name="candidate_name"
                               class="form-control" value="{{ old('candidate_name', request('candidate_name')) }}" placeholder="Enter Candidate Name" required>
                    </div>

                    {{-- Application Number / Roll Number --}}
                    <div class="col-md-6">
                        <label for="application_no" class="form-label fw-bold small text-muted">APPLICATION NUMBER / ROLL NUMBER</label>
                        <input type="text" id="application_no" name="application_no" 
                               class="form-control" value="{{ request('application_no') }}" placeholder="Enter Application Number / Roll Number">
                    </div>

                    {{-- Mobile Number --}}
                    <div class="col-md-6">
                        <label for="mobile" class="form-label fw-bold small text-muted">MOBILE NUMBER</label>
                        <input type="text" id="mobile" name="mobile" 
                               class="form-control" value="{{ request('mobile') }}" placeholder="Enter Mobile Number">
                    </div>

                    {{-- Father Name --}}
                    <div class="col-md-6">
                        <label for="father_name" class="form-label fw-bold small text-muted">FATHER NAME</label>
                        <input type="text" id="father_name" name="father_name" 
                               class="form-control" value="{{ request('father_name') }}" placeholder="Enter Father Name">
                    </div>

                    {{-- Mother Name --}}
                    <div class="col-md-6">
                        <label for="mother_name" class="form-label fw-bold small text-muted">MOTHER NAME</label>
                        <input type="text" id="mother_name" name="mother_name" 
                               class="form-control" value="{{ request('mother_name') }}" placeholder="Enter Mother Name">
                    </div>

                    {{-- Enrollment Number --}}
                    <div class="col-md-6">
                        <label for="enrollment_no" class="form-label fw-bold small text-muted">ENROLLMENT NUMBER</label>
                        <input type="text" id="enrollment_no" name="enrollment_no"
                               class="form-control" value="{{ old('enrollment_no', request('enrollment_no')) }}" placeholder="Enter Enrollment Number">
                    </div>

                    {{-- Date of Birth --}}
                    <div class="col-md-6">
                        <label for="dob" class="form-label fw-bold small text-muted">DATE OF BIRTH</label>
                        <input type="date" id="dob" name="dob" 
                               class="form-control" value="{{ request('dob') }}">
                    </div>

                    {{-- Start Year --}}
                    <div class="col-md-6">
                        <label for="start_year" class="form-label fw-bold small text-muted">START YEAR <span class="text-danger">*</span></label>
                        <input type="number" id="start_year" name="start_year" min="1950" max="2100" step="1"
                               class="form-control" value="{{ old('start_year', request('start_year')) }}" placeholder="e.g. 2024" required>
                    </div>

                    {{-- End Year --}}
                    <div class="col-md-6">
                        <label for="end_year" class="form-label fw-bold small text-muted">END YEAR <span class="text-danger">*</span></label>
                        <input type="number" id="end_year" name="end_year" min="1950" max="2100" step="1"
                               class="form-control" value="{{ old('end_year', request('end_year')) }}" placeholder="e.g. 2027" required>
                    </div>

                    {{-- Aadhaar Card Upload --}}
                    <div class="col-md-6">
                        <label for="aadhar_card" class="form-label fw-bold small text-muted">AADHAAR CARD</label>
                        <input type="file" id="aadhar_card" name="aadhar_card" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                    </div>

                    {{-- Marksheet Upload --}}
                    <div class="col-md-6">
                        <label for="marksheet" class="form-label fw-bold small text-muted">MARKSHEET 1</label>
                        <input type="file" id="marksheet" name="marksheet" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                    </div>
                    <div class="col-md-6">
                        <label for="marksheet" class="form-label fw-bold small text-muted">MARKSHEET 2</label>
                        <input type="file" id="marksheet" name="marksheetone" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required                                                                                        >
                    </div>
                    <div class="col-md-6">
                        <label for="marksheet" class="form-label fw-bold small text-muted">MARKSHEET 3</label>
                        <input type="file" id="marksheet" name="marksheettwo" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                    </div>
                    <div class="col-md-6">
                        <label for="marksheet" class="form-label fw-bold small text-muted">MARKSHEET 4</label>
                        <input type="file" id="marksheet" name="marksheetthree" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                    <div class="col-md-6">
                        <label for="marksheet" class="form-label fw-bold small text-muted">MARKSHEET 5</label>
                        <input type="file" id="marksheet" name="marksheetfour" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    </div>

                    {{-- Combined CC and TC Dropdown --}}
                    <div class="col-md-6">
                        <label for="document_type" class="form-label fw-bold small text-muted">CERTIFICATE (CC/TC)</label>
                        <select id="document_type" name="document_type" class="form-select">
                            <option value="">Select Certificate</option>
                            <option value="both">Both CC & TC Available</option>
                            <option value="cc_only">Only CC Available</option>
                            <option value="tc_only">Only TC Available</option>
                        </select>
                    </div>

                    {{-- Buttons --}}
                    <div class="col-md-12 d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-primary">Submit</button>
                        <a href="{{ route('home') }}" class="btn btn-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>
    </div>                                                                                                                                                              
</div>
@endsection

@section('script')
@endsection
