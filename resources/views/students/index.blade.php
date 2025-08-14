@extends('layouts.app')

@section('title', 'students')

@section('content')
<div class="container mt-5">
    <h2>students List</h2>
    <a href="{{ route('students.create') }}" class="btn btn-primary mb-3">Add student</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $students)
            <tr>
                <td>{{ $students ->id }}</td>
                <td>{{ $students->first_name }}</td>
                <td>{{ $students->last_name }}</td>
                <td>
                    <a href="{{ route('students.show', $students->id) }}" class="btn btn-sm btn-info">Show</a>
                    <a href="{{ route('students.edit', $students->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    @if(auth()->user()->is_admin)
                    <form action="{{ route('students.destroy', $students->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection