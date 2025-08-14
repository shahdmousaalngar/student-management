@extends("layouts.app")
@section('title',"Create Student")
@section("content")
    <form action="{{route("students.store")}}" method="POST">
        @csrf
        <div class="input-container">
            <input type="text" id="first_name" name="first_name"/>
            <label for="first_name">First Name</label>
        </div>
        <div class="input-container">
            <input type="text" name="last_name" id="last_name">
            <label for="last_name">Last Name</label>
        </div>
        <div class="input-container">
            <input type="email" name="email" id="email">
            <label for="email">Email</label>
        </div>
        <div class="input-container">
            <input type="text" name="age" id="age">
            <label for="age">Age</label>
        </div>
        <input type="submit" value="Add Student">
    </form>

@endsection
