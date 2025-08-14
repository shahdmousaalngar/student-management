@extends("layouts.app")
@section('title',"Edit classroom")
@section("content")
    <form action="{{route("classrooms.update",$classroom->id)}}" class="input-form" method="POST">
        @csrf
        @method("PUT")
        <div class="input-container">
            <input type="text" id="name" name="name" value="{{$classroom->name}}"/>
            <label for="name">Name</label>
        </div>
        <div class="input-container">
            <input type="text" name="floor" id="floor" value="{{$classroom->floor}}">
            <label for="floor">Floor</label>
        </div>
        <input type="hidden" name="creator_id" value="{{auth()->id()}}">

        <input type="submit" class="btn btn-primary" value="Edit classroom">
    </form>

@endsection
