@extends('layouts.layout1')

@section('title', 'Edit Teacher')

@section('content')
    <form method="POST" action="{{ route('teachers.update', $teacher) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="full_name" class="form-label">Full Name</label>
            <input type="text"
                   name="full_name"
                   id="full_name"
                   class="form-control"
                   value="{{ old('full_name', $teacher->full_name) }}"
                   required>
            @error('full_name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="gender" class="form-label">Gender</label>
            <input type="text"
                   name="gender"
                   id="gender"
                   class="form-control"
                   value="{{ old('gender', $teacher->gender) }}"
                   required>
            @error('gender')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="tel" class="form-label">Telephone</label>
            <input type="tel"
                   name="tel"
                   id="tel"
                   class="form-control"
                   value="{{ old('tel', $teacher->tel) }}"
                   required>
            @error('tel')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Save</button>
        <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection
