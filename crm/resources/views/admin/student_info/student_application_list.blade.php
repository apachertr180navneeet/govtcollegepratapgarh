@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <div class="row align-items-center mb-3">
        <div class="col-md-6">
            <h5 class="mb-0">
                <span class="text-primary fw-light">Student Applications</span>
            </h5>
        </div>
        <div class="col-md-6 d-flex justify-content-md-end gap-2 mt-2 mt-md-0">
            <input type="text" id="applicationSearch" class="form-control form-control-sm" style="max-width: 240px;"
                   placeholder="Search name, roll no, mobile...">
            <a href="{{ route('admin.student.info.search') }}" class="btn btn-sm btn-primary text-nowrap">
                Search Student
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0" id="applicationsTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Application / Roll No</th>
                            <th>Enrollment No</th>
                            <th>Session</th>
                            <th>Candidate Name</th>
                            <th>Mobile</th>
                            <th>Father Name</th>
                            <th>Mother Name</th>
                            <th>Aadhaar</th>
                            <th>Marksheets</th>
                            <th>Certificate Type</th>
                            <th>Status</th>
                            <th>Document Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($applications as $index => $app)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    @if($app->link == 1)
                                        <a href="{{ route('admin.student.info.show', $app->student_id) }}" class="fw-semibold">
                                            {{ $app->application_no }}
                                        </a>
                                    @else
                                        {{ $app->application_no }}
                                    @endif
                                </td>
                                <td>{{ $app->enrollment_no ?: '-' }}</td>
                                <td>
                                    @if(!empty($app->start_year) || !empty($app->end_year))
                                        {{ $app->start_year ?? '' }}{{ (!empty($app->start_year) && !empty($app->end_year)) ? '-' : '' }}{{ $app->end_year ?? '' }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $app->candidate_name ?: '-' }}</td>
                                <td>{{ $app->mobile }}</td>
                                <td>
                                    @if($app->link == 1)
                                        <a href="{{ route('admin.student.info.show', $app->student_id) }}">
                                            {{ $app->father_name }}
                                        </a>
                                    @else
                                        {{ $app->father_name }}
                                    @endif
                                </td>
                                <td>{{ $app->mother_name }}</td>
                                <td>
                                    @if($app->aadhar_card)
                                        <a href="{{ $app->aadhar_card }}" target="_blank" class="btn btn-xs btn-outline-info">
                                            View
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        @php
                                            $marksheets = [
                                                'M1' => $app->marksheet,
                                                'M2' => $app->marksheetone,
                                                'M3' => $app->marksheettwo,
                                                'M4' => $app->marksheetthree,
                                                'M5' => $app->marksheetfour,
                                            ];
                                        @endphp
                                        @foreach($marksheets as $label => $url)
                                            @if($url)
                                                <a href="{{ $url }}" target="_blank" class="btn btn-xs btn-outline-secondary">
                                                    {{ $label }}
                                                </a>
                                            @endif
                                        @endforeach
                                    </div>
                                </td>
                                <td>{{ $app->document_type ?: '-' }}</td>
                                <td>
                                    @if($app->link == 1)
                                        <span class="badge bg-label-success">Linked</span>
                                    @else
                                        <span class="badge bg-label-warning">Not Linked</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $docStatus = (string) ($app->status_cartifacate ?? '0');
                                        $statusStyle = match($docStatus) {
                                            '1' => 'background-color: #e8fadf; color: #2b7a0b; border-color: #b7eb9f;',
                                            '2' => 'background-color: #ffe5e5; color: #b42318; border-color: #f5b5b5;',
                                            default => 'background-color: #fff8e6; color: #9a6700; border-color: #f5d98e;',
                                        };
                                    @endphp
                                    <form action="{{ route('admin.student.info.update.document.status') }}" method="POST" class="d-flex align-items-center gap-1">
                                        @csrf
                                        <input type="hidden" name="application_id" value="{{ $app->id }}">
                                        <select name="status_cartifacate"
                                                class="form-select form-select-sm"
                                                style="min-width: 115px; font-weight: 600; {{ $statusStyle }}"
                                                onchange="this.form.submit()">
                                            <option value="0" {{ $docStatus === '0' ? 'selected' : '' }}>Pending</option>
                                            <option value="1" {{ $docStatus === '1' ? 'selected' : '' }}>Provided</option>
                                            <option value="2" {{ $docStatus === '2' ? 'selected' : '' }}>Rejected</option>
                                        </select>
                                    </form>
                                </td>
                                <td>
                                    @php
                                        $docType = strtolower(trim((string) ($app->document_type ?? '')));
                                        $showTC = in_array($docType, ['tc_only', 'transfer certificate (tc)', 'both', 'both cc & tc', 'both cc and tc', ''], true);
                                        $showCC = in_array($docType, ['cc_only', 'character certificate (cc)', 'both', 'both cc & tc', 'both cc and tc', ''], true);
                                    @endphp
                                    <div class="d-flex gap-1 text-nowrap">
                                        @if($showTC)
                                            <form action="{{ route('admin.student.info.generate.tc') }}" method="POST" style="display:inline;">
                                                @csrf
                                                <input type="hidden" name="application_id" value="{{ $app->id }}">
                                                @if($app->student_id)
                                                    <input type="hidden" name="student_id" value="{{ $app->student_id }}">
                                                @endif
                                                <button type="submit" class="btn btn-xs btn-primary">Download TC</button>
                                            </form>
                                        @endif
                                        @if($showCC)
                                            <form action="{{ route('admin.student.info.generate.cc') }}" method="POST" style="display:inline;">
                                                @csrf
                                                <input type="hidden" name="application_id" value="{{ $app->id }}">
                                                @if($app->student_id)
                                                    <input type="hidden" name="student_id" value="{{ $app->student_id }}">
                                                @endif
                                                <button type="submit" class="btn btn-xs btn-success">Download CC</button>
                                            </form>
                                        @endif
                                        @if(!$showTC && !$showCC)
                                            <span class="text-muted">N/A</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="14" class="text-center text-muted py-4">No student applications found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    (function () {
        const searchInput = document.getElementById('applicationSearch');
        const rows = document.querySelectorAll('#applicationsTable tbody tr');
        if (!searchInput) return;

        searchInput.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            rows.forEach(function (row) {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(q) ? '' : 'none';
            });
        });
    })();
</script>
@endsection
