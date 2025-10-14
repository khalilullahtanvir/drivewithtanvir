@extends('backend.layouts.app')

@section('content')
<div class="container">
    <h3>Course Details List</h3>
    <a href="{{ route('course_detail.create') }}" class="btn btn-primary mb-3">Add Course Detail</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Course Name</th>
                <th>Duration</th>
                <th>Instructor</th>
                <th>Price</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($course_details as $detail)
            <tr>
                <td>{{ $detail->id }}</td>
                <td>{{ $detail->course->name ?? 'N/A' }}</td>
                <td>{{ $detail->duration }}</td>
                <td>{{ $detail->instructor_name }}</td>
                <td>{{ $detail->price }}</td>
                <td>
                    <a href="{{ route('course_detail.edit', $detail->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('course_detail.destroy', $detail->id) }}" method="POST" style="display:inline-block">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this item?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
