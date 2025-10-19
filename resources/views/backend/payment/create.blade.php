@extends('backend.layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Add New Payment</h3>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('payment.store') }}" method="POST">
        @csrf

        <div class="card shadow-sm p-4">

            {{-- Enrollment --}}
            <div class="mb-3">
                <label for="enrollment_id" class="form-label">Select Enrollment</label>
                <select name="enrollment_id" id="enrollment_id" class="form-select" required>
                    <option value="">-- Select Enrollment --</option>
                    @foreach($enrollments as $enrollment)
                        <option value="{{ $enrollment->id }}">
                            ID #{{ $enrollment->id }} — {{ $enrollment->student->name ?? 'N/A' }} ({{ $enrollment->course->name ?? 'N/A' }})
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Amount --}}
            <div class="mb-3">
                <label for="amount" class="form-label">Amount</label>
                <input type="number" name="amount" id="amount" class="form-control" value="{{ old('amount') }}" step="0.01" required>
            </div>

            {{-- Payment Method --}}
            <div class="mb-3">
                <label for="method" class="form-label">Payment Method</label>
                <select name="method" id="method" class="form-select" required>
                    <option value="">-- Select Method --</option>
                    <option value="cash">Cash</option>
                    <option value="bkash">bKash</option>
                    <option value="nagad">Nagad</option>
                    <option value="bank">Bank Transfer</option>
                    <option value="other">Other</option>
                </select>
            </div>

            {{-- Payment Date --}}
            <div class="mb-3">
                <label for="payment_date" class="form-label">Payment Date</label>
                <input type="date" name="payment_date" id="payment_date" class="form-control" value="{{ old('payment_date') }}">
            </div>

            {{-- Status --}}
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select" required>
                    <option value="pending">Pending</option>
                    <option value="paid">Paid</option>
                    <option value="failed">Failed</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Save Payment</button>
            <a href="{{ route('payment.index') }}" class="btn btn-secondary">Back</a>

        </div>
    </form>
</div>
@endsection
