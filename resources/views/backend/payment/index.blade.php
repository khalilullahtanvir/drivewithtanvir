@extends('backend.layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">All Payments</h3>
    <a href="{{ route('payment.create') }}" class="btn btn-primary mb-3">Add Payment</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Enrollment</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($payments as $payment)
            <tr>
                <td>{{ $payment->id }}</td>
                <td>{{ $payment->enrollment->id ?? 'N/A' }}</td>
                 <td>{{ $payment->enrollment->user->name ?? 'N/A' }}</td>
                <td>{{ $payment->enrollment->course->title ?? 'N/A' }}</td>
                <td>{{ $payment->amount }}</td>
                <td>{{ $payment->method }}</td>
                <td>{{ $payment->payment_date }}</td>
                <td>{{ $payment->status }}</td>
                <td>{{ $payment->enrollment->user->name ?? 'N/A' }}</td>
                <td>{{ $payment->enrollment->course->title ?? 'N/A' }}</td>

                <td>
                    <a href="{{ route('payment.edit', $payment->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('payment.destroy', $payment->id) }}" method="POST" style="display:inline-block;">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Delete this?')" class="btn btn-danger btn-sm">Del</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
