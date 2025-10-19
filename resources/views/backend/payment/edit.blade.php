@extends('backend.layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Edit Payment</h3>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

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

    <form action="{{ route('payment.update', $payment->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card shadow-sm p-4">

            {{-- Enrollment (readonly) --}}
            <div class="mb-3">
                <label for="enrollment" class="form-label">Enrollment</label>
                <input type="text" class="form-control" 
                    value="{{ $payment->enrollment->student->name ?? 'N/A' }} - {{ $payment->enrollment->course->name ?? 'N/A' }}" 
                    readonly>
            </div>

            {{-- Amount --}}
            <div class="mb-3">
                <label for="amount" class="form-label">Amount</label>
                <input type="number" name="amount" id="amount" class="form-control" 
                    value="{{ old('amount', $payment->amount) }}" step="0.01" required>
            </div>

            {{-- Payment Method --}}
            <div class="mb-3">
                <label for="method" class="form-label">Payment Method</label>
                <select name="method" id="method" class="form-select" required>
                    <option value="cash" {{ $payment->method == 'cash' ? 'selected' : '' }}>Cash</option>
                    <option value="bkash" {{ $payment->method == 'bkash' ? 'selected' : '' }}>bKash</option>
                    <option value="nagad" {{ $payment->method == 'nagad' ? 'selected' : '' }}>Nagad</option>
                    <option value="bank" {{ $payment->method == 'bank' ? 'selected' : '' }}>Bank Transfer</option>
                    <option value="other" {{ $payment->method == 'other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            {{-- Payment Date --}}
            <div class="mb-3">
                <label for="payment_date" class="form-label">Payment Date</label>
                <input type="date" name="payment_date" id="payment_date" class="form-control"
                    value="{{ old('payment_date', $payment->payment_date ? \Carbon\Carbon::parse($payment->payment_date)->format('Y-m-d') : '') }}">
            </div>

            {{-- Status --}}
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select" required>
                    <option value="pending" {{ $payment->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="paid" {{ $payment->status == 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="failed" {{ $payment->status == 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Update Payment</button>
            <a href="{{ route('payment.index') }}" class="btn btn-secondary">Back</a>

        </div>
    </form>
</div>
@endsection

