@extends("layouts.app")
@section('title',"Edit Student")
@section("content")
    <form action="{{route("students.update",$student->id)}}" method="POST">
        @csrf
        @method("PUT")
        <div class="input-container">
            <input type="text" id="first_name" name="first_name" value="{{$student->first_name}}"/>
            <label for="first_name">First Name</label>
        </div>
        <div class="input-container">
            <input type="text" name="last_name" id="last_name" value="{{$student->last_name}}">
            <label for="last_name">Last Name</label>
        </div>
        <div class="input-container">
            <input type="email" name="email" id="email" value="{{$student->email}}">
            <label for="email">Email</label>
        </div>
        <div class="input-container">
            <input type="text" value={{$student->age}} name="age" id="age">
            <label for="age">Age</label>
        </div>
        <input type="submit" value="Edit Student">
    </form>

@endsection
