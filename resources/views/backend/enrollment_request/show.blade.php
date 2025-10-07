@extends('backend.layouts.app')

@section('content')
<div class="container">
    <h2>Enrollment Details</h2>
    <p><strong>ID:</strong> {{ $enrollment->id }}</p>
    <p><strong>Student Name:</strong> {{ $enrollment->student_name }}</p>
    <p><strong>Course Name:</strong> {{ $enrollment->course_name }}</p>
    <p><strong>Enroll Date:</strong> {{ $enrollment->enroll_date }}</p>
    <a href="{{ route('enrollment.index') }}" class="btn btn-secondary">Back</a>
</div>
@endsection
@extends('backend.layouts.app')
@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Enrollment Details</h4>
                    <div>
                        <a href="{{ route('enrollment.edit', $enrollment->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('enrollment.destroy', $enrollment->id) }}" method="POST" style="display: inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this enrollment?')">Delete</button>
                        </form>
                    </div>
                </div>
                
                <div class="card-body">
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success">
                            <p>{{ $message }}</p>
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">Basic Information</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <th width="30%">Enrollment ID:</th>
                                            <td>{{ $enrollment->id }}</td>
                                        </tr>
                                        <tr>
                                            <th>Student Name:</th>
                                            <td>{{ $enrollment->student?->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Course:</th>
                                            <td>{{ $enrollment->course?->title }}</td>
                                        </tr>
                                        <tr>
                                            <th>Enrollment Date:</th>
                                            <td>{{ $enrollment->enrollment_date }}</td>
                                        </tr>
                                        <tr>
                                            <th>Status:</th>
                                            <td>
                                                <span class="badge badge-{{ $enrollment->status == 'approved' ? 'success' : ($enrollment->status == 'completed' ? 'info' : ($enrollment->status == 'cancelled' ? 'danger' : 'warning')) }}">
                                                    {{ ucfirst($enrollment->status ?? 'pending') }}
                                                </span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">Payment Information</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <th width="30%">Payment Method:</th>
                                            <td>{{ $enrollment->payment_method ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Amount Paid:</th>
                                            <td>
                                                @if ($enrollment->amount_paid > 0)
                                                    <span class="text-success">${{ number_format($enrollment->amount_paid, 2) }}</span>
                                                @else
                                                    <span class="text-danger">Unpaid</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Transaction ID:</th>
                                            <td>{{ $enrollment->transaction_id ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Payment Status:</th>
                                            <td>
                                                @if ($enrollment->amount_paid > 0)
                                                    <span class="badge badge-success">Paid</span>
                                                @else
                                                    <span class="badge badge-danger">Unpaid</span>
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    @if ($enrollment->notes)
                        <div class="card mt-3">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">Additional Notes</h5>
                            </div>
                            <div class="card-body">
                                <p>{{ $enrollment->notes }}</p>
                            </div>
                        </div>
                    @endif
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('enrollment.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                        
                        @if ($enrollment->status == 'pending')
                            <form action="{{ route('enrollment.update', $enrollment->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="approved">
                                <button type="submit" class="btn btn-success" onclick="return confirm('Are you sure you want to approve this enrollment?')">
                                    <i class="fas fa-check"></i> Approve Enrollment
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection