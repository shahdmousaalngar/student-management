@extends("layouts.app")
@section('title','Show Student')
@section("content")
    <div class="data-wrapper show">
        <div>
            <span class="label">ID</span>
            <span class="data">{{$student->id}}</span>
        </div>
        <div>
            <span class="label">First Name</span>
            <span class="data">{{$student->first_name}}</span>
        </div>
        <div>
            <span class="label">Last Name</span>
            <span class="data">{{$student->last_name}}</span>
        </div>
        <div>
            <span class="label">Email</span>
            <span class="data">{{$student->email}}</span>
        </div>
        <div>
            <span class="label">Age</span>
            <span class="data">{{$student->age}}</span>
        </div>

    </div>
@endsection
