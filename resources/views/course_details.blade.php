@extends('layouts.master')
@section('content')

 <!-- Page Header Start -->
    <div class="container-fluid page-header py-6 my-6 mt-0 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center">
            <h1 class="display-4 text-white animated slideInDown mb-4">Course Details</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a class="text-white" href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a class="text-white" href="{{ route('frontend.courses.index') }}">Courses</a></li>
                    <li class="breadcrumb-item text-primary active" aria-current="page">{{ $course->title }}</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->


    <!-- Course Details Start -->
    <div class="container-xxl py-6">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="position-relative overflow-hidden mb-5">
                        <img class="img-fluid w-100" src="{{ asset('storage/courses/' . $course->image) }}" alt="{{ $course->title }}">
                    </div>
                    
                    <h2 class="mb-4">{{ $course->title }}</h2>
                    
                    <div class="d-flex align-items-center mb-4">
                        <div class="d-inline-block bg-primary text-white fs-5 py-1 px-4 me-3">BDT {{ $course->price }}</div>
                        <div class="d-flex">
                            <span class="me-3"><i class="fa fa-signal text-primary me-2"></i>Level: {{ $course->level }}</span>
                            <span><i class="fa fa-calendar-alt text-primary me-2"></i>Duration: {{ $course->duration_hours }} Hours</span>
                        </div>
                    </div>
                    
                    <div class="mb-5">
                        <h4 class="mb-3">Course Description</h4>
                        <p>{{ $course->description }}</p>
                    </div>
                    
                    <div class="row g-4 mb-5">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0 btn-lg-square bg-primary me-3">
                                    <i class="fa fa-check text-white"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0">Fully Licensed</h5>
                                    <span>Clita erat ipsum lorem sit sed stet duo justo</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0 btn-lg-square bg-primary me-3">
                                    <i class="fa fa-check text-white"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0">Online Tracking</h5>
                                    <span>Clita erat ipsum lorem sit sed stet duo justo</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0 btn-lg-square bg-primary me-3">
                                    <i class="fa fa-check text-white"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0">Affordable Fee</h5>
                                    <span>Clita erat ipsum lorem sit sed stet duo justo</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0 btn-lg-square bg-primary me-3">
                                    <i class="fa fa-check text-white"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0">Best Trainers</h5>
                                    <span>Clita erat ipsum lorem sit sed stet duo justo</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex align-items-center">
                        <a href="{{ route('frontend.courses.index') }}" class="btn btn-primary py-3 px-5">Back to Courses</a>
                        <a href="{{ route('enrollment_request', $course->id) }}" class="btn btn-secondary py-3 px-5 ms-3">Enroll Now</a>
                    </div>
                </div>
                
                <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="bg-light rounded p-5 mb-4">
                        <h4 class="mb-4">Course Information</h4>
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Course Level</th>
                                <td>{{ $course->level }}</td>
                            </tr>
                            <tr>
                                <th>Duration</th>
                                <td>{{ $course->duration_hours }} Hours</td>
                            </tr>
                            <tr>
                                <th>Price</th>
                                <td>BDT {{ $course->price }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <span class="badge badge-{{ $course->status == 'active' ? 'success' : 'danger' }}">
                                        {{ ucfirst($course->status) }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="bg-light rounded p-5">
                        <h4 class="mb-4">Need Help?</h4>
                        <p class="mb-4">Tempor erat elitr rebum at clita. Diam dolor diam ipsum sit. Aliqu diam amet diam et eos. Clita erat ipsum et lorem et sit.</p>
                        <a href="tel:+0123456789" class="btn btn-primary py-3 px-5">Call Us Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Course Details End -->

@endsection