@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <div class="row align-items-center mb-3">
        <div class="col-md-6">
            <h5 class="mb-0">
                <span class="text-primary fw-light">Student Info</span>
            </h5>
        </div>
        <div class="col-md-6 text-md-end mt-2 mt-md-0">
            <a href="{{ route('admin.student.info.search') }}" class="btn btn-sm btn-primary">
                Search Student
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0" id="usersTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Application / Roll No</th>
                            <th>Mobile</th>
                            <th>Gender</th>
                            <th>Date of Birth</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $index => $student)
                            <tr>
                                <td>{{ $students->firstItem() + $index }}</td>
                                <td>{{ $student->student_name ?: '-' }}</td>
                                <td>{{ $student->application_no ?: '-' }}</td>
                                <td>{{ $student->mobile ?: '-' }}</td>
                                <td>{{ $student->gender ? ucfirst($student->gender) : '-' }}</td>
                                <td>{{ $student->dob ?: '-' }}</td>
                                <td>
                                    <a href="{{ route('admin.student.info.show', $student->id) }}" class="btn btn-xs btn-primary">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No students found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="d-flex justify-content-end mt-3">
                    {{ $students->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
