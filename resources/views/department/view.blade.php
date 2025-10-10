@extends('layouts.new')

@section('title', 'Add Department')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg rounded-4 border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center rounded-top-4">
            <h4 class="mb-0">Department List</h4>
            <a href="{{ route('create') }}" class="btn btn-light btn-sm">
                <i class="bi bi-plus-circle"></i> Add Department
            </a>
        </div>

        <div class="card-body">
            @if($dep->isEmpty())
            <div class="text-center text-muted py-4">
                <i class="bi bi-exclamation-circle fs-3"></i>
                <p class="mt-2 mb-0">No departments found.</p>
            </div>
            @else
            <div class="table-responsive">
                <form action="{{ route('department.view') }}" method="GET" class="mb-3">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control"
                            placeholder="Search Department"
                            value="{{ $search }}"> 
                        <button class="btn btn-primary" type="submit">Search</button>
                    </div>
                </form>
                <table class="table table-hover align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>Department Name</th>
                            <th>Short Name</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dep as $deps)
                        <tr>
                            <td>{{ $deps->dept_name }}</td>
                            <td>{{ $deps->short_name }}</td>
                            <td class="text-center">
                                <a href="{{route('department.edit',$deps->id)}}" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <a href="{{route('department.delete',$deps->id)}}" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this department?');">
                                    <i class="bi bi-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection