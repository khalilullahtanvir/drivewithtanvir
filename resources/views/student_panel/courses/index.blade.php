@extends('layouts.student_panel_app')
@section('content')

<!-- Courses Start -->
<div class="container-xxl courses py-6 pb-0">
    <div class="container">
        
        <div class="row g-4 justify-content-center">
            @forelse ($courses as $course)
            <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="courses-item d-flex flex-column bg-white overflow-hidden h-100">
                    <div class="text-center p-4 pt-0">
                        <div class="d-inline-block bg-primary text-white fs-5 py-1 px-4 mb-4">BDT{{$course->price}}</div>
                        <h5 class="mb-3">{{$course->title}}</h5>
                        <p>{{$course->description}}</p>
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item small"><i class="fa fa-signal text-primary me-2"></i>{{$course->level}}</li>
                            <li class="breadcrumb-item small"><i class="fa fa-calendar-alt text-primary me-2"></i>{{$course->time}}</li>
                        </ol>
                    </div>
                    <div class="position-relative mt-auto">
                        <img class="img-fluid" src="{{ asset('storage/courses/' . $course->image) }}" alt="">
                        <div class="courses-overlay">
                            <a href="{{ route('course.detail', $course->id) }}" class="btn btn-outline-primary btn-sm">View Details</a>
                        </div>
                        
                       
                    </div>
                </div>
            </div>
            @empty
                <div class="col-12 text-center">
                    <h4>No courses available at the moment.</h4>
                </div>
            @endforelse
        </div>
    </div>
</div>
<!-- Courses End -->

@endsection