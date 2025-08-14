@extends("layouts.app")
@section('title',"Edit Subject")
@section("content")
    <form action="{{route("subjects.update",$subject->id)}}" class="input-form" method="POST">
        @csrf
        @method("PUT")
        <div class="input-container">
            <input type="text" name="name" id="name" value="{{$subject->name}}">
            <label for="name">Name</label>
        </div>

        <input type="hidden" name="creator_id" value="{{auth()->id()}}">
        <input type="submit" class="btn btn-primary" value="Edit subject">
    </form>

@endsection
