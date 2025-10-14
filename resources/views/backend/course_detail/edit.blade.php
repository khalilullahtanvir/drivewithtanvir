@extends('backend.layouts.app')

@section('content')
<div class="container">
    <h3>Edit Course Detail</h3>

    <form action="{{ route('course_detail.update', $course_detail->id) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>Course</label>
            <select name="course_id" class="form-control" required>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}" {{ $course->id == $course_detail->course_id ? 'selected' : '' }}>
                        {{ $course->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Duration</label>
            <input type="text" name="duration" value="{{ $course_detail->duration }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Instructor Name</label>
            <input type="text" name="instructor_name" value="{{ $course_detail->instructor_name }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Price</label>
            <input type="number" name="price" value="{{ $course_detail->price }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Overview</label>
            <textarea name="overview" class="form-control" rows="3">{{ $course_detail->overview }}</textarea>
        </div>

        <div class="mb-3">
            <label>Requirements</label>
            <textarea name="requirements" class="form-control" rows="3">{{ $course_detail->requirements }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
    </form>
</div>
@endsection
