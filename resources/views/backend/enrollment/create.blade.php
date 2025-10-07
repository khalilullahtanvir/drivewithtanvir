@extends('backend.layouts.app')

@section('content')
<div class="container">
    <h3>Add Enrollment</h3>

    <form action="{{ route('enrollment.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Student Name</label>
            <input type="text" name="student_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Course Name</label>
            <input type="text" name="course_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Enroll Date</label>
            <input type="date" name="enroll_date" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Save</button>
        <a href="{{ route('enrollment.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
