@extends('layouts.student_panel_app')
@section('content')

 <!-- Page Header Start -->
    <div class="container-fluid page-header py-6 my-6 mt-0 wow fadeIn" data-wow-delay="0.1s">
        <div class="container text-center">
           <a class="btn btn-outline-primary border-2" href="">Hello {{auth()->guard('student')->user()->name}}</a>
           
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
            
            <div class="row g-4 justify-content-center">
                <div class="col-12">
                    
                </div>
            </div>
        </div>
    </div>
    <!-- Courses End -->

@endsection