@extends('admin.layouts.app')

@section('content')
<div class="container-fluid flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-12">
            <h5 class="py-2 mb-3">
                <span class="text-primary fw-light">Settings /</span> Admission Fee Settings
            </h5>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-6 col-lg-8 col-md-10">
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
                <div class="card-header">
                    <h5 class="mb-0">Admission Form Fee</h5>
                    <small class="text-muted">Yahan se update ki gayi fees website admission form aur Razorpay checkout par automatically apply hogi.</small>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.settings.update') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="admission_fee" class="form-label">College Admission Fee (&#8377;) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="1" id="admission_fee" name="admission_fee"
                                   class="form-control" value="{{ old('admission_fee', $setting->admission_fee) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="processing_charge" class="form-label">Digital Processing Charge (&#8377;)</label>
                            <input type="number" step="0.01" min="0" id="processing_charge" name="processing_charge"
                                   class="form-control" value="{{ old('processing_charge', $setting->processing_charge) }}">
                        </div>

                        <div class="alert alert-light border d-flex justify-content-between align-items-center mb-4">
                            <strong>Total Payable:</strong>
                            <strong class="text-primary fs-5" id="totalPayablePreview">
                                &#8377;{{ number_format((float) $setting->admission_fee + (float) $setting->processing_charge, 2) }}
                            </strong>
                        </div>

                        <button type="submit" class="btn btn-primary">Save Settings</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    (function () {
        const feeInput = document.getElementById('admission_fee');
        const chargeInput = document.getElementById('processing_charge');
        const preview = document.getElementById('totalPayablePreview');

        function updateTotal() {
            const fee = parseFloat(feeInput.value) || 0;
            const charge = parseFloat(chargeInput.value) || 0;
            preview.innerHTML = '&#8377;' + (fee + charge).toFixed(2);
        }

        if (feeInput && chargeInput && preview) {
            feeInput.addEventListener('input', updateTotal);
            chargeInput.addEventListener('input', updateTotal);
        }
    })();
</script>
@endsection
