@extends('backend.layouts.app')

@section('content')
<div class="container">
    <h3>Add Course Detail</h3>

    <form action="{{ route('course_detail.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Course</label>
            <select name="course_id" class="form-control" required>
                <option value="">Select Course</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}">{{ $course->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Duration</label>
            <input type="text" name="duration" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Instructor Name</label>
            <input type="text" name="instructor_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Price</label>
            <input type="number" name="price" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Overview</label>
            <textarea name="overview" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3">
            <label>Requirements</label>
            <textarea name="requirements" class="form-control" rows="3"></textarea>
        </div>

        <button type="submit" class="btn btn-success">Save</button>
    </form>
</div>
@endsection
