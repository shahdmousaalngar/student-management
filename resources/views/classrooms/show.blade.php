@extends("layouts.app")
@section('title','Show Classroom')
@section("content")
    <div class="data-wrapper show">
        <div>
            <span class="label">ID</span>
            <span class="data">{{$classroom->id}}</span>
        </div>
        <div>
            <span class="label">Name</span>
            <span class="data">{{$classroom->name}}</span>
        </div>
        <div>
            <span class="label">Floor</span>
            <span class="data">{{$classroom->floor}}</span>
        </div>
        <div>
            <span class="label">Creator</span>
            <span class="data">{{$classroom->creator->name}}</span>
        </div>

    </div>
@endsection
