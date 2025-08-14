@extends("layouts.app")
@section('title','Show Teacher')
@section("content")
    <div class="data-wrapper show">
        <div>
            <span class="label">ID</span>
            <span class="data">{{$teacher->id}}</span>
        </div>
        <div>
            <span class="label">Name</span>
            <span class="data">{{$teacher->name}}</span>
        </div>
        <div>
            <span class="label">Email</span>
            <span class="data">{{$teacher->email}}</span>
        </div>
        <div>
            <span class="label">Creator</span>
            <span class="data">{{$teacher->creator->name}}</span>
        </div>


    </div>
@endsection
