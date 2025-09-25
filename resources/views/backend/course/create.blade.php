@extends('backend.layouts.app')

@section('content')
<div class="container">
    <h2>Create New Course</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('course.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="title">Course Title</label>
            <input type="text" name="title" id="title" value="{{ old('title') }}" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="description">Course Description</label>
            <textarea name="description" id="description" class="form-control">{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label for="duration_hours">Duration (Hours)</label>
            <input type="number" name="duration_hours" id="duration_hours" value="{{ old('duration_hours') }}" class="form-control">
        </div>

        <div class="form-group">
            <label for="price">Course Price</label>
            <input type="number" name="price" id="price" value="{{ old('price') }}" class="form-control">
        </div>

        <div class="form-group">
            <label for="level">Course Level</label>
            <input type="text" name="level" id="level" value="{{ old('level') }}" class="form-control">
        </div>

        <div class="form-group">
            <label for="category_id">Category</label>
            <select name="category_id" id="category_id" class="form-control">
                <option value="">-- Select Category --</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- ✅ Image Upload --}}
        <div class="form-group">
            <label for="image">Course Image</label>
            <input type="file" name="image" id="image" class="form-control">
        </div>

        <button type="submit" class="btn btn-success mt-3">Create</button>
    </form>
</div>
@endsection
