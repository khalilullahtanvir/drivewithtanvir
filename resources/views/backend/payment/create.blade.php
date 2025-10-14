@extends('backend.layouts.app')

@section('content')
<div class="container">
    <h3>Add Payment</h3>
    <form action="{{ route('payment.store') }}" method="POST">
        @csrf
        <div class="form-group mb-2">
            <label>Enrollment</label>
            <select name="enrollment_id" class="form-control">
                @foreach($enrollments as $enroll)
                    <option value="{{ $enroll->id }}">Enrollment #{{ $enroll->id }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group mb-2">
            <label>Amount</label>
            <input type="text" name="amount" class="form-control">
        </div>

        <div class="form-group mb-2">
            <label>Method</label>
            <select name="method" class="form-control">
                <option value="cash">Cash</option>
                <option value="bkash">bKash</option>
                <option value="bank">Bank</option>
            </select>
        </div>

        <div class="form-group mb-2">
            <label>Payment Date</label>
            <input type="date" name="payment_date" class="form-control">
        </div>

        <div class="form-group mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="paid">Paid</option>
                <option value="unpaid">Unpaid</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Save Payment</button>
    </form>
</div>
@endsection
