@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">

            {{-- Success Message --}}
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Dashboard Card --}}
            <div class="card shadow-sm border-0">
                <div class="card-body text-center py-5">
                    <h3 class="fw-bold text-primary mb-2">Welcome back, {{ Auth::user()->name }} 👋</h3>
                    <p class="text-muted mb-4">
                        You’re successfully logged in to <strong>ConnectHub</strong> — your space to share posts, engage, and connect.
                    </p>

                    <a href="{{ route('posts.index') }}" class="btn btn-primary px-4 py-2">
                        <i class="bi bi-chat-dots me-1"></i> Go to Posts
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
