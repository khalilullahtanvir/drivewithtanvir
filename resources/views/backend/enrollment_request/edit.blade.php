@extends('backend.layouts.app')

@section('content')
<div class="container">
    <h3>Edit Enrollment Request</h3>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if($user)
        <p><strong>User:</strong> {{ $user->name }} ({{ $user->email }})</p>
    @endif
    <form action="{{ route('enrollment_request.update', $enrollment_request->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Student Name</label>
            <input type="text" name="name" class="form-control" value="{{ $enrollment_request->name }}">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $enrollment_request->email }}" required>
        </div>
        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ $enrollment_request->phone }}" required>
        </div>
        <div class="mb-3">
            <label>Address</label>
            <input type="text" name="address" class="form-control" value="{{ $enrollment_request->address }}" required>
        </div>
        <!-- enrollment status -->
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="pending" {{ $enrollment_request->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ $enrollment_request->status == 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="rejected" {{ $enrollment_request->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Course Name</label>
            <input type="text" name="course_name" class="form-control" value="{{ $enrollment_request->course?->title }}" required readonly>
        </div>

        <div class="mb-3">
            <label>Enroll Date</label>
            <input type="date" name="enroll_date" class="form-control" value="">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('enrollment.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
