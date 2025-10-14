@extends('layouts.master')
@section('content')


<div class="container my-5">
    <div class="row">
        <div class="col-md-6">
            @if($course->image)
                <img src="{{ asset('storage/courses/' . $course->image) }}" alt="{{ $course->title }}" class="img-fluid rounded shadow">
            @else
                <img src="https://via.placeholder.com/500x300" alt="No Image" class="img-fluid rounded shadow">
            @endif
        </div>

        <div class="col-md-6">
            <h2>{{ $course->title }}</h2>
            <p class="text-muted">{{ $course->category->title ?? 'No Category' }}</p>

            @if($course->detail)
                <p><strong>Instructor:</strong> {{ $course->detail->instructor_name }}</p>
                <p><strong>Duration:</strong> {{ $course->detail->duration }}</p>
                <p><strong>Price:</strong> {{ number_format($course->detail->price, 2) }} ৳</p>
            @else
                <p>No course details found.</p>
            @endif

            <a href="{{ route('front.enrollment_request', $course->id) }}" class="btn btn-primary mt-3">Enroll Now</a>
        </div>
    </div>

    @if($course->detail)
    <div class="mt-5">
        <h4>Overview</h4>
        <p>{{ $course->detail->overview }}</p>

        <h4>Requirements</h4>
        <p>{{ $course->detail->requirements }}</p>
    </div>
    @endif
</div>

@endsection
