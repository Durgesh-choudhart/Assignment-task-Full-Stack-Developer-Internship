@extends('layouts.app')

@section('title', 'Edit Post')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-body">
            <h5 class="fw-semibold mb-3 text-primary">Edit Post</h5>
            <form action="{{ route('posts.update', $post->id) }}" method="POST">
                @csrf
                @method('PUT')
                <textarea name="content" class="form-control mb-3" rows="4" required>{{ $post->content }}</textarea>
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary px-4">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
