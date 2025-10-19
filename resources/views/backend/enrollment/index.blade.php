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
                <th>ID</th>
                <th>Student</th>
                <th>Course</th>
                <th>Enroll Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($enrollments as $enrollment)
            <tr>
                <td>{{ $enrollment->id }}</td>
                <td>{{ $enrollment->student?->name }}</td>
                <td>{{ $enrollment->course->name }}</td>
                <td>{{ \Carbon\Carbon::parse($enrollment->enrollment_date)->format('d M, Y') }}</td>
                <td>
                    <a href="{{ route('enrollment.edit', $enrollment->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('enrollment.destroy', $enrollment->id) }}" method="POST" style="display:inline-block">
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
