@extends('admin.blogs.master')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Card -->
            <div class="card shadow-lg border-0 rounded-4">
                <!-- Header -->
                <div class="card-header bg-info text-white py-3 rounded-top-4">
                    <h4 class="mb-0">
                        <i class="bi bi-journal-plus me-2"></i> Add New Blog
                    </h4>
                </div>

                <!-- Body -->
                <div class="card-body p-4" style="background-color: #e0f7fa;">
                    <form action="{{ route('admin.blogs.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                        @csrf

                        <!-- Title -->
                        <div class="mb-3">
                            <label for="title" class="form-label fw-bold text-dark">Blog Title</label>         
                            <input type="text" name="title" id="title" 
                                   class="form-control border-info shadow-sm text-dark"
                                   style="background-color:#e0f7fa;" placeholder="Enter blog title" required>
                            @error('title')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                          <label class="form-label fw-bold text-dark">Blog Image</label>
                        <div class="mb-3">
                           
                            
                            <input type="file" name="image" id="image" class="d-none" onchange="updateFileName()">
                            
                            <label for="image" class="btn btn-info text-white shadow-sm">
                                <i class="bi bi-upload"></i> Choose File
                            </label>
                            <span id="file-name" class="ms-2 text-dark">No file chosen</span>

                            <div class="form-text text-secondary mt-2">
                                Accepted formats: JPG, JPEG, PNG
                            </div>
                            @error('image')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Content -->
                        <div class="mb-3">
                            <label for="content" class="form-label fw-bold text-dark">Content</label>
                            <textarea name="content" id="content" rows="6"
                                      class="form-control border-info shadow-sm text-dark"
                                      style="background-color:#e0f7fa;" placeholder="Write blog content..." required></textarea>
                            @error('content')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-info">
                                <i class="bi bi-arrow-left"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-info text-white shadow-sm">
                                <i class="bi bi-save"></i> Save Blog
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- End Card -->
        </div>
    </div>
</div>

@endsection
