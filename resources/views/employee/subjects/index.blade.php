@extends('layouts.employee.app')

@section('content')
<div class="container">

    <h4>Your Subjects</h4>

    <ul class="list-group">
        @foreach($subjects as $item)
            <li class="list-group-item">
                <a href="{{ route('employee.subjects.show', $item->branchSemesterSubject->subject->id) }}">
                    {{ $item->branchSemesterSubject->subject->title }}
                </a>
            </li>
        @endforeach
    </ul>

</div>
@endsection