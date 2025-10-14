@extends('layouts.master')
@section('content')

 <!-- Page Header Start -->
    <div class="container-fluid page-header py-6 my-6 mt-0 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center">
           <a class="btn btn-outline-primary border-2" href="{{ route('front.enrollment_request', $course->id) }}">Enrollment Request</a>


            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                    <li class="breadcrumb-item text-primary active" aria-current="page">Enrollment Requsest</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Courses Start -->
    <div class="container-xxl">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif
            <div class="text-center mx-auto mb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                <h6 class="text-primary text-uppercase mb-2">{{$course->name}}</h6>
                <h1 class="display-6 mb-4">Price: {{$course->price}}</h1>
            </div>
            <div class="row g-4 justify-content-center">
                <div class="col-md-6">
                <div class="col-12">
                    
                    <form action="{{route('enrollment_request_store')}}" method="post">
                        @csrf
                        <input type="hidden" name="course_id" value="{{$course->id}}">
                         <p class="text-muted">{{ $course->category->name ?? 'No Category' }}</p>

                            @if($course->detail)
                                <p><strong>Instructor:</strong> {{ $course->detail->instructor_name }}</p>
                                <p><strong>Duration:</strong> {{ $course->detail->duration }}</p>
                                <p><strong>Price:</strong> {{ number_format($course->detail->price, 2) }} ৳</p>
                            @else
                                <p>No course details found.</p>
                            @endif
                        <div class="row g-3">
                            
                            <div class="col-12 text-center">
                                <button class="btn btn-primary py-3 px-5" type="submit">Send Request</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Courses End -->

@endsection