@extends("layouts.app")
@section('title',"Edit Teacher")
@section("content")
    <form action="{{route("teachers.update",$teacher->id)}}" class="input-form" method="POST">
        @csrf
        @method("PUT")
        <div class="input-container">
            <input type="text" name="name" id="name" value="{{$teacher->name}}">
            <label for="name">Name</label>
        </div>
        <div class="input-container">
            <input type="email" name="email" id="email" value="{{$teacher->email}}">
            <label for="email">Email</label>
        </div>
        <input type="hidden" name="creator_id" value="{{auth()->id()}}">
        <input type="submit" class="btn btn-primary" value="Edit teacher">
    </form>

@endsection
