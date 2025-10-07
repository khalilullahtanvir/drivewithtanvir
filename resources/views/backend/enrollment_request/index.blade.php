@extends('backend.layouts.app')

@section('content')
<div class="container">
    <h3>Enrollment List</h3>
    <a href="{{ route('enrollment.create') }}" class="btn btn-primary mb-3">Add Enrollment</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#SL</th>
                <th>Course</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($enrollment_requests as $i=>$enrollment)
            <tr>
                <td>{{ ++$i }}</td>
                <td>{{ $enrollment->course?->title }}</td>
                <td>{{ $enrollment->name }}</td>
                <td>{{ $enrollment->email }}</td>
                <td>{{ $enrollment->phone }}</td>
                <td>{{ $enrollment->address }}</td>
                <td>
                    <a href="{{ route('enrollment_request.edit', $enrollment->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('enrollment_request.destroy', $enrollment->id) }}" method="POST" style="display:inline-block">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
