@extends('backend.layouts.app')

@section('content')
<div class="container">
    <h3>Add Enrollment</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('enrollment.store') }}" method="POST">
        @csrf

        {{-- Student Select --}}
        <div class="mb-3">
            <label for="student_id" class="form-label">Student</label>
            <select name="student_id" id="student_id" class="form-control" required>
                <option value="">-- Select Student --</option>
                @foreach($students as $student)
                    <option value="{{ $student->id }}">{{ $student->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Course Select --}}
        <div class="mb-3">
            <label for="course_id" class="form-label">Course</label>
            <select name="course_id" id="course_id" class="form-control" required>
                <option value="">-- Select Course --</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}">{{ $course->title }}</option>
                @endforeach
            </select>
        </div>

        {{-- Enrollment Date --}}
        <div class="mb-3">
            <label for="enrollment_date" class="form-label">Enroll Date</label>
            <input type="date" name="enrollment_date" id="enrollment_date" 
                   class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Add</button>
        <a href="{{ route('enrollment.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
