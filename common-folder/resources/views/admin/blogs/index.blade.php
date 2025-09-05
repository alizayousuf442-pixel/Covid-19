@extends('admin.blogs.master')

@section('content')
<div class="container py-5">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold text-white">Manage Blogs</h1>
        <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-circle"></i> Add Blog
        </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Blog Cards -->
    <div class="row g-4">
        @forelse($blogs as $blog)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0">
                    <!-- Blog Image -->
                    <img src="{{ asset('storage/' . $blog->image) }}" 
                         class="card-img-top" 
                         alt="{{ $blog->title }}" 
                         style="height: 200px; object-fit: cover;">

                    <!-- Blog Details -->
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-truncate">{{ $blog->title }}</h5>
                        <p class="text-muted small mb-3">By {{ $blog->author }}</p>
                          <p class="text-white small mb-3">By {{ $blog->content }}</p>



                        <!-- Actions -->
                        <div class="mt-auto d-flex justify-content-between">
                            <a href="{{ route('admin.blogs.edit', $blog->id) }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>

                            <form action="{{ route('admin.blogs.destroy', $blog->id) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Are you sure you want to delete this blog?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <div class="alert alert-info p-4 shadow-sm">
                    <h5>No blogs found</h5>
                    <p class="mb-0">
                        <a href="{{ route('admin.blogs.create') }}" class="text-primary fw-bold">Add your first blog</a>
                    </p>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-4 d-flex justify-content-center">
        {{ $blogs->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
