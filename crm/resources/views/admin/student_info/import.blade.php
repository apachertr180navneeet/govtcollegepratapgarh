@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <div class="row align-items-center mb-3">
        <div class="col-md-6">
            <h5 class="mb-0">
                <span class="text-primary fw-light">Student Import</span>
            </h5>
        </div>
        <div class="col-md-6 text-md-end mt-2 mt-md-0 d-flex justify-content-md-end gap-2">
            <a href="{{ route('admin.student.info.import.sample') }}" class="btn btn-sm btn-success">
                Download Sample (.xlsx)
            </a>
            <a href="{{ route('admin.student.info.list') }}" class="btn btn-sm btn-secondary">
                Back to List
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-6 col-lg-8">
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

            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.student.info.import.post') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="import_data" class="form-label">Import Student Excel File (.xlsx, .xls)</label>
                            <input type="file" id="import_data" name="import_data" class="form-control" accept=".xlsx,.xls" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Import</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
