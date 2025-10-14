@extends('backend.layouts.app')

@section('content')
<div class="container">
    <h3>Enrollment List</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#SL</th>
                <th>Course</th>
                <th>Student Name</th>
                <th>Student Email</th>
                <th>Student Phone</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($enrollment_requests as $i=>$enrollment)
            <tr>
                <td>{{ ++$i }}</td>
                <td>{{ $enrollment->course?->name }}</td>
                <td>{{ $enrollment->student->name }}</td>
                <td>{{ $enrollment->student->email }}</td>
                <td>{{ $enrollment->student->phone }}</td>
                <td>{{ $enrollment->status }}</td>
                <td>
                    <a onclick="return confirm('are you sure?')" href="{{ route('enrollment_request.edit', $enrollment->id) }}" class="btn btn-warning btn-sm">Approve</a>
                    <a onclick="return confirm('are you sure?')" href="{{ route('enrollment_request.show', $enrollment->id) }}" class="btn btn-danger btn-sm">Reject</a>
                    
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
