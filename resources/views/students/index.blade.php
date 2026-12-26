@extends('layouts.layout1')

@section('title', 'បញ្ជីនិស្សិត')

@section('content')
    <a href="{{ route('students.create') }}" class="btn btn-info mb-3">
        Add Student
    </a>

    <table class="table table-hover table-bordered">
        <thead class="table-dark">
            <tr>
                <th class="col-2">ID</th>
                <th>Name</th>
                <th>Image</th>
                <th class="col-3">Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($students as $s)
                <tr>
                    <td>{{ $s->id }}</td>
                    <td>{{ $s->full_name }}</td>
                    <td>
                        @if ($s->image && file_exists(public_path('storage/' . $s->image)))
                            <img src="{{ asset('storage/' . $s->image) }}"
                                 alt="Student Image"
                                 width="80"
                                 height="80"
                                 style="object-fit: cover; border-radius: 5px;">
                        @else
                            <img src="{{ asset('storage/students/blank.png') }}"
                                 alt="Default Image"
                                 width="80"
                                 height="80"
                                 style="object-fit: cover; border-radius: 5px;">
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('students.edit', $s->id) }}"
                           class="btn btn-primary">
                            Edit
                        </a>

                        <form method="POST"
                              action="{{ route('students.destroy', $s->id) }}"
                              style="display:inline"
                              onsubmit="return confirm('Are you sure you want to delete this student?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">
                        No students found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="d-flex justify-content-center">
        {{ $students->links('pagination::bootstrap-4') }}
    </div>
@endsection
