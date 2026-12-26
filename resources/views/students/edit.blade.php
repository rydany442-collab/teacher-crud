@extends('layouts.layout1')
@section('title', 'កែប្រែទិន្នន័យសនិសិត្ស')
@section('content')
    <form method="POST" action="{{ route('students.update', $student->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="full_name_text" class="form-label">Full Name</label>
            <input type="text" value="{{ old('full_name', $student->full_name) }}" name="full_name" placeholder="Enter Full Name" class="form-control" id="full_name_text">
            @error('full_name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">Student Image</label>
            @if ($student->image && file_exists(public_path('storage/' . $student->image)))
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $student->image) }}" alt="Current student image" width="80" height="80" style="object-fit: cover; border-radius: 5px;">
                </div>
            @endif
            <input type="file" name="image" id="image" class="form-control" accept="image/jpeg,image/png">
            @error('image')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
    </form>
@endsection
