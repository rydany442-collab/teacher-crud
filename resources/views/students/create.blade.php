@extends('layouts.layout1')
@section('title', 'Create Student')
@section('content')
    <form method="POST" action="{{ route('students.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="full_name_text" class="form-label">Full Name</label>
            <input type="text" name="full_name" placeholder="Enter Full Name" class="form-control" id="full_name_text" value="{{ old('full_name') }}">
            @error('full_name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">Student Image</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/jpeg,image/png">
            @error('image')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
    </form>
@endsection
