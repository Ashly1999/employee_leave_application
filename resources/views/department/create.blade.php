@extends('layouts.new')

@section('title', 'Add Department')
@section('content')
<form action="{{route('store')}}" method="POST">
    @csrf
    <div class="mb-6">
        <label for="deptName" class="form-label">Department Name</label>
        <input type="text" id="deptName" name="dept_name" class="form-control" placeholder="Enter Department Name" required>
    </div>

    <div class="mb-3">
        <label for="shortName" class="form-label">Short Name</label>
        <input type="text" id="shortName" name="short_name" class="form-control" placeholder="Enter Short Name" required>
    </div>

    <button type="submit" class="btn btn-primary">Save</button>
    <a href="{{route('department.view')}}" class="btn btn-secondary">View</a>

</form>
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success!',
        text: '{{ session("success") }}',
        timer: 2000,
        showConfirmButton: false
    });
</script>
@endif
@endsection