@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <div class="row align-items-center mb-3">
        <div class="col-md-6">
            <h5 class="mb-0">
                <span class="text-primary fw-light">Search Student</span>
            </h5>
        </div>
        <div class="col-md-6 text-md-end mt-2 mt-md-0">
            <a href="{{ route('admin.student.info.list') }}" class="btn btn-sm btn-secondary">
                Back to List
            </a>
        </div>
    </div>

    @if(isset($error))
        <div class="alert alert-danger">{{ $error }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.student.info.search') }}" method="GET">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="application_no" class="form-label">Application / Roll Number</label>
                        <input type="text" id="application_no" name="application_no" class="form-control"
                               value="{{ request('application_no') }}" placeholder="Enter Application / Roll Number">
                    </div>
                    <div class="col-md-6">
                        <label for="mobile" class="form-label">Mobile Number</label>
                        <input type="text" id="mobile" name="mobile" class="form-control"
                               value="{{ request('mobile') }}" placeholder="Enter Mobile Number">
                    </div>
                    <div class="col-md-6">
                        <label for="father_name" class="form-label">Father Name</label>
                        <input type="text" id="father_name" name="father_name" class="form-control"
                               value="{{ request('father_name') }}" placeholder="Enter Father Name">
                    </div>
                    <div class="col-md-6">
                        <label for="dob" class="form-label">Date of Birth</label>
                        <input type="date" id="dob" name="dob" class="form-control"
                               value="{{ request('dob') }}">
                    </div>
                    <div class="col-12 d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-primary">Search</button>
                        <a href="{{ route('admin.student.info.search') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
