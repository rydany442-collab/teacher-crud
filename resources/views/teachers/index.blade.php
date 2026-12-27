@extends('layouts.layout1')

@section('title', 'Teachers List')

@section('content')
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('teachers.create') }}" class="btn btn-info mb-3">
        Add Teacher
    </a>

    <table class="table table-hover table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Gender</th>
                <th>Telephone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($teachers as $teacher)
                <tr>
                    <td>{{ $teacher->id }}</td>
                    <td>{{ $teacher->full_name }}</td>
                    <td>{{ $teacher->gender }}</td>
                    <td>{{ $teacher->tel }}</td>
                    <td>
                        <a href="{{ route('teachers.show', $teacher) }}" class="btn btn-secondary">
                            View
                        </a>
                        <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-primary">
                            Edit
                        </a>
                        <form method="POST"
                              action="{{ route('teachers.destroy', $teacher) }}"
                              style="display:inline"
                              onsubmit="return confirm('Are you sure you want to delete this teacher?')">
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
                    <td colspan="5" class="text-center">
                        No teachers found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="d-flex justify-content-center">
        {{ $teachers->links('pagination::bootstrap-4') }}
    </div>
@endsection
