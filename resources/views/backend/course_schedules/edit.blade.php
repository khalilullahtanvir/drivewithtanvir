@extends('backend.layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header">Edit Course Schedule</div>
                
                {{-- Show all validation errors --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <div class="card-body">
                    <form action="{{ route('course_schedules.update', $courseSchedule->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label>Course</label>
                            <select name="course_id" class="form-control" required>
                                <option value="">-- Select Course --</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" {{ $courseSchedule->course_id == $course->id ? 'selected' : '' }}>
                                        {{ $course->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('course_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label>Day</label>
                            <select name="days" class="form-control" required>
                                <option value="">-- Select Day --</option>
                                <option value="Monday" {{ $courseSchedule->days == 'Monday' ? 'selected' : '' }}>Monday</option>
                                <option value="Tuesday" {{ $courseSchedule->days == 'Tuesday' ? 'selected' : '' }}>Tuesday</option>
                                <option value="Wednesday" {{ $courseSchedule->days == 'Wednesday' ? 'selected' : '' }}>Wednesday</option>
                                <option value="Thursday" {{ $courseSchedule->days == 'Thursday' ? 'selected' : '' }}>Thursday</option>
                                <option value="Friday" {{ $courseSchedule->days == 'Friday' ? 'selected' : '' }}>Friday</option>
                                <option value="Saturday" {{ $courseSchedule->days == 'Saturday' ? 'selected' : '' }}>Saturday</option>
                                <option value="Sunday" {{ $courseSchedule->days == 'Sunday' ? 'selected' : '' }}>Sunday</option>
                            </select>
                            @error('days')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label>Start Time</label>
                            <input type="time" name="start_time" class="form-control" value="{{ $courseSchedule->start_time }}" required>
                            @error('start_time')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                         
                        <div class="mb-3">
                            <label>End Time</label>
                            <input type="time" name="end_time" class="form-control" value="{{ $courseSchedule->end_time }}" required>
                            @error('end_time')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label>Location</label>
                            <input type="text" name="location" class="form-control" value="{{ $courseSchedule->location }}">
                            @error('location')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label>Capacity</label>
                            <input type="number" name="capacity" class="form-control" value="{{ $courseSchedule->capacity }}">
                            @error('capacity')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                       

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('course_schedules.index') }}" class="btn btn-secondary">Back</a>
                            <button type="submit" class="btn btn-success">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection