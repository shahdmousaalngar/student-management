@extends('layouts.app')

@section('title', 'Classrooms')

@section('content')
<div class="container mt-5">
    <h2>Classrooms List</h2>
    <a href="{{ route('classrooms.create') }}" class="btn btn-primary mb-3">Add Classroom</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Floor</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($classrooms as $classroom)
            <tr>
                <td>{{ $classroom->id }}</td>
                <td>{{ $classroom->name }}</td>
                <td>{{ $classroom->floor }}</td>
                <td>
                    <a href="{{ route('classrooms.show', $classroom->id) }}" class="btn btn-sm btn-info">Show</a>
                    <a href="{{ route('classrooms.edit', $classroom->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('classrooms.destroy', $classroom->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
