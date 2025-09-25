@extends('backend.layouts.app')

@section('content')
<div class="container">
    <h2>Edit Course</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('course.update', $course->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">Course Title</label>
            <input type="text" name="title" id="title" value="{{ $course->title }}" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="description">Course Description</label>
            <textarea name="description" id="description" class="form-control">{{ $course->description }}</textarea>
        </div>

        <div class="form-group">
            <label for="duration_hours">Duration (Hours)</label>
            <input type="number" name="duration_hours" id="duration_hours" value="{{ $course->duration_hours }}" class="form-control">
        </div>

        <div class="form-group">
            <label for="price">Course Price</label>
            <input type="number" name="price" id="price" value="{{ $course->price }}" class="form-control">
        </div>

        <div class="form-group">
            <label for="level">Course Level</label>
            <input type="text" name="level" id="level" value="{{ $course->level }}" class="form-control">
        </div>

        <div class="form-group">
            <label for="category_id">Category</label>
            <select name="category_id" id="category_id" class="form-control">
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $course->category_id == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- ✅ Image Upload --}}
        <div class="form-group">
            <label for="image">Course Image</label>
            <input type="file" name="image" id="image" class="form-control">

            @if($course->image)
                <p>Current Image:</p>
                <img src="{{ asset('storage/' . $course->image) }}" alt="Course Image" width="150">
            @endif
        </div>

        <button type="submit" class="btn btn-primary mt-3">Update</button>
    </form>
</div>
@endsection
