@extends('layouts.master')
@section('content')

<!-- Courses Start -->
<div class="container-xxl courses my-6 py-6 pb-0">
    <div class="container">
        <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
            <h6 class="text-primary text-uppercase mb-2">Tranding Courses</h6>
            <h1 class="display-6 mb-4">Our Courses Upskill You With Driving Training</h1>
        </div>
        <div class="row g-4 justify-content-center">
            @forelse ($feature_course as $course)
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
                        
                        <div class="courses-overlay">
                            
                             @auth('student')
                                <a class="btn btn-outline-primary border-2" href="{{ route('front.enrollment_request', $course->id) }}">Enrollment Request</a>
                            @else
                                <a class="btn btn-outline-secondary border-2" href="{{ route('student_panel.login') }}">Login to enroll</a>
                            @endauth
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