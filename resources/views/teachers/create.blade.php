@extends("layouts.app")
@section('title',"Create Student")
@section("content")
    <form action="{{route("teachers.store")}}" class="input-form" method="POST">
        @csrf
        <div class="input-container">
            <input type="text" id="name" name="name"/>
            <label for="name">Name</label>
        </div>
        <div class="input-container">
            <input type="text" name="email" id="email">
            <label for="email">Email</label>
        </div>
        <input type="hidden" name="creator_id" value="{{auth()->id()}}">
        <input type="submit" class="btn btn-primary" value="Add Teacher">
    </form>

@endsection
