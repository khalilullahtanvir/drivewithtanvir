@extends('backend.layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header">User Details</div>

                <div class="card-body">
                    <p><strong>Name:</strong> {{ $user->name }}</p>
                    <p><strong>Email:</strong> {{ $user->email }}</p>
                    <p><strong>Phone:</strong> {{ $user->phone ?? 'N/A' }}</p>
                    <p><strong>Address:</strong> {{ $user->address ?? 'N/A' }}</p>
                    <p><strong>User Type:</strong> {{ ucfirst($user->user_type) }}</p>
                    <p><strong>Created At:</strong> {{ $user->created_at->format('d M, Y h:i A') }}</p>

                    <div class="d-flex justify-content-between mt-3">
                        <a href="{{ route('user.index') }}" class="btn btn-secondary">Back</a>
                        <a href="{{ route('user.edit', $user->id) }}" class="btn btn-warning">Edit</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
