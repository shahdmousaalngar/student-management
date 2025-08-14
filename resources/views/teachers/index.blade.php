@extends("layouts.app")
@section("title","Classrooms")
@section("content")
    <div class="data-wrapper">
        <table>
            <thead>
                <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Age</th>
                <th>Show</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
            </thead>
            <tbody>
                @foreach($teachers as $teacher)
                    <tr class="mb-4 p-4 bg-white rounded shadow-md">
                        <td>{{$teacher->id}}</td>
                        <td>{{ $teacher->first_name }}<td>
                        <td>{{ $teacher->last_name }}</td>
                        <td>{{$teacher->email}}</td>
                        <td>{{$teacher->creator?->first_name}}</td>
                        <td>
                            <a class="btn btn-success" href="{{route("teachers.show",$teacher->id)}}">Show</a>
                        </td>
                        <td>
                            <a class="btn btn-primary" href="{{route("teachers.edit",$teacher->id)}}">Edit</a>
                        </td>
                        <td>
                            <form method="post" action="{{route("teachers.destroy",$teacher->id)}}">
                                @csrf
                                @method("delete")
                                <input type="submit" class="btn btn-danger" value="Delete">
                            </form>
                        </td>
                        @endforeach
                    </tr>
            </tbody>
        </table>
    </div>
    <a href="{{route("teachers.create")}}" class="btn btn-primary mt-4">Add</a>
@endsection
