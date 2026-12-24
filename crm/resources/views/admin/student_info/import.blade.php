@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <div class="row align-items-center mb-3">
        <div class="col-md-6">
            <h5 class="mb-0">
                <span class="text-primary fw-light">Student Import</span>
            </h5>
        </div>
        <div class="col-md-6 d-flex justify-content-md-end gap-2 mt-2 mt-md-0">
            <a href="{{ route('admin.student.info.import.sample') }}" class="btn btn-sm btn-success">
                <i class="bx bx-download me-1"></i> Download Sample (.xlsx)
            </a>
            <a href="{{ route('admin.student.info.list') }}" class="btn btn-sm btn-secondary">
                Back to List
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1">Upload Excel File</h5>
                        <small class="text-muted">Bulk import student records into CRM (.xlsx or .xls, max 5 MB)</small>
                    </div>
                    <span class="badge bg-label-primary">Excel Import</span>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.student.info.import.post') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <label for="import_data" class="d-block border border-2 border-dashed rounded p-4 text-center mb-3"
                               style="cursor: pointer; background-color: #f8f9fa; border-color: #d9dee3 !important;">
                            <i class="bx bx-cloud-upload text-primary" style="font-size: 2.5rem;"></i>
                            <div class="fw-semibold mt-2" id="selectedFileName">Click to choose an Excel file (.xlsx / .xls)</div>
                            <small class="text-muted d-block mt-1">First row must contain column headings (A to BG)</small>
                            <input type="file" id="import_data" name="import_data" class="d-none" accept=".xlsx,.xls" required>
                        </label>

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('admin.student.info.import.sample') }}" class="text-success small fw-semibold">
                                <i class="bx bx-file me-1"></i> Need format? Download sample file
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-upload me-1"></i> Import Students
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">Import Instructions</h5>
                </div>
                <div class="card-body">
                    <ol class="ps-3 mb-3 text-muted small" style="line-height: 1.8;">
                        <li>Click <strong>Download Sample (.xlsx)</strong> to get the exact template.</li>
                        <li>Do <strong>not</strong> delete or reorder Row 1 headings (columns <code>A</code>–<code>BG</code>).</li>
                        <li>Add student records starting from <strong>Row 2</strong>.</li>
                        <li>Select the saved <code>.xlsx</code> or <code>.xls</code> file and click <strong>Import Students</strong>.</li>
                    </ol>

                    <div class="border-top pt-3">
                        <div class="small fw-semibold mb-2">Key Columns for Linking &amp; Certificates:</div>
                        <div class="d-flex flex-wrap gap-1">
                            <span class="badge bg-label-secondary">C: application_no</span>
                            <span class="badge bg-label-secondary">E: student_name</span>
                            <span class="badge bg-label-secondary">L: dob</span>
                            <span class="badge bg-label-secondary">N: mobile</span>
                            <span class="badge bg-label-secondary">O: father_name</span>
                            <span class="badge bg-label-secondary">P: mother_name</span>
                            <span class="badge bg-label-secondary">AK–AM: subjects</span>
                            <span class="badge bg-label-secondary">BG: class</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    (function () {
        const fileInput = document.getElementById('import_data');
        const labelText = document.getElementById('selectedFileName');
        if (!fileInput || !labelText) return;

        fileInput.addEventListener('change', function () {
            if (this.files && this.files.length > 0) {
                labelText.textContent = 'Selected: ' + this.files[0].name;
                labelText.classList.add('text-primary');
            } else {
                labelText.textContent = 'Click to choose an Excel file (.xlsx / .xls)';
                labelText.classList.remove('text-primary');
            }
        });
    })();
</script>
@endsection
