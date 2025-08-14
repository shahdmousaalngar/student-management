@extends("layouts.app")
@section('title','Show Teacher')
@section("content")
    <div class="data-wrapper show">
        <div>
            <span class="label">ID</span>
            <span class="data">{{$subject->id}}</span>
        </div>
        <div>
            <span class="label">Name</span>
            <span class="data">{{$subject->name}}</span>
        </div>
        <div>
            <span class="label">Creator</span>
            <span class="data">{{$subject->creator->name}}</span>
        </div>

    </div>
@endsection
