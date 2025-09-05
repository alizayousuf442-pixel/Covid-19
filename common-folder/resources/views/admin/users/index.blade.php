@extends('admin.users.master')

@section('content')
<div class="container mt-5">
    <h2>Manage Users</h2>

    <a href="{{ route('admin.users.create') }}" class="btn btn-primary mb-3">Add User</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Responsive Table -->
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Password (Hashed)</th>
                    <th>Created At</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td class="text-white">{{ $user->id }}</td>
                    <td class="text-white">{{ $user->name }}</td>
                    <td class="text-white">{{ $user->email }}</td>
                    <td class="text-white">{{ $user->password }}</td>
                    <td class="text-white">{{ $user->created_at->format('Y-m-d') }}</td>
                    
                    <!-- Edit Button -->
                    <td>
                        <a href="{{ route('admin.users.edit', $user->id) }}" 
                           class="btn btn-warning btn-sm w-100">
                           Edit
                        </a>
                    </td>
                    
                    <!-- Delete Button -->
                    <td>
                        <form action="{{ route('admin.users.destroy', $user->id) }}" 
                              method="POST" 
                              onsubmit="return confirm('Are you sure you want to delete this user?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm w-100">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
