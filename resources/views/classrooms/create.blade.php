@extends("layouts.app")
@section('title',"Create Student")
@section("content")
    <form action="{{route("classrooms.store")}}" method="POST">
        @csrf
        <div class="input-container">
            <input type="text" id="name" name="name"/>
            <label for="name">Name</label>
        </div>
        <div class="input-container">
            <input type="text" name="floor" id="floor">
            <label for="floor">Floor</label>
        </div>
        <input type="hidden" name="creator_id" value="{{auth()->id()}}">

        <input type="submit" class="btn btn-primary" value="Add classroom">
    </form>

@endsection
