@extends('layouts.layout1')

@section('title', 'Teacher Details')

@section('content')
    <table class="table table-bordered">
        <tbody>
            <tr>
                <th>ID</th>
                <td>{{ $teacher->id }}</td>
            </tr>
            <tr>
                <th>Full Name</th>
                <td>{{ $teacher->full_name }}</td>
            </tr>
            <tr>
                <th>Gender</th>
                <td>{{ $teacher->gender }}</td>
            </tr>
            <tr>
                <th>Telephone</th>
                <td>{{ $teacher->tel }}</td>
            </tr>
        </tbody>
    </table>

    <a href="{{ route('teachers.edit', $teacher) }}" class="btn btn-primary">Edit</a>
    <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Back</a>
@endsection
