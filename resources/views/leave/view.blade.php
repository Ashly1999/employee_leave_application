@extends('layouts.new')

@section('title', 'Add Leave')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg rounded-4 border-0">
        <!-- Card Header -->
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center rounded-top-4">
            <h4 class="mb-0">Leave List</h4>

            <!-- Button trigger modal -->
            <button type="button" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addLeaveModal">
                <i class="bi bi-plus-circle"></i> Create Leave
            </button>
        </div>

        <!-- Card Body -->
        <div class="card-body">
          
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>Leave Type</th>
                            <th>Description</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leave as $leaves)
                        <tr>
                            <td>{{ $leaves->leave_type }}</td>
                            <td>{{ $leaves->description }}</td>
                            <td class="text-center">
                                <a href="{{ route('leave.edit', $leaves->id) }}" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>

                                <a href="{{route('leave.delete', $leaves->id)}}" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this leave?');">
                                    <i class="bi bi-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
         
        </div>
    </div>
</div>

<!-- Add Leave Modal -->
<div class="modal fade" id="addLeaveModal" tabindex="-1" aria-labelledby="addLeaveModalLabel" aria-hidden="true">
    <form method="POST" action="{{ route('leave.store') }}">
        @csrf
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addLeaveModalLabel">Add Leave</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Leave Type -->
                    <div class="mb-3">
                        <label for="leave_type" class="form-label">Leave Type</label>
                        <input type="text" name="leave_type" id="leave_type" class="form-control" maxlength="50" required>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" class="form-control" rows="4" placeholder="Enter description"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Leave</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection