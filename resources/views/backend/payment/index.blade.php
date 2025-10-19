@extends('backend.layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">All Payments</h3>

    <a href="{{ route('payment.create') }}" class="btn btn-primary mb-3">Add Payment</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Student</th>
                <th>Course</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Date</th>
                <th>Status</th>
                <th width="150">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    {{-- Student Name --}}
                    <td>{{ $payment->enrollment->student->name ?? 'N/A' }}</td>

                    {{-- Course Name --}}
                    <td>{{ $payment->enrollment->course->name ?? 'N/A' }}</td>

                    <td>{{ number_format($payment->amount, 2) }}</td>
                    <td>{{ ucfirst($payment->method) }}</td>
                    <td>{{ \Carbon\Carbon::parse($payment->payment_date)->format('d M, Y') }}</td>

                    {{-- Status badge --}}
                    <td>
                        @if($payment->status == 'paid')
                            <span class="badge bg-success">Paid</span>
                        @elseif($payment->status == 'pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                        @else
                            <span class="badge bg-secondary">{{ ucfirst($payment->status) }}</span>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('payment.edit', $payment->id) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('payment.destroy', $payment->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Are you sure to delete this payment?')" class="btn btn-sm btn-danger">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted">No payment records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
