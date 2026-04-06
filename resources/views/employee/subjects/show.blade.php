@extends('layouts.employee.app')

@section('content')
<div class="container">

    <h4>{{ $subject->title }}</h4>

    {{-- Add Module --}}
    <form method="POST" action="{{ route('employee.modules.store', $subject->id) }}">
        @csrf
        <div class="row mb-3">
            <div class="col">
                <input type="number" name="module_no" class="form-control" placeholder="Module No" required>
            </div>
            <div class="col">
                <input type="text" name="title" class="form-control" placeholder="Title" required>
            </div>
            <div class="col">
                <button class="btn btn-primary">Add Module</button>
            </div>
        </div>
    </form>

    {{-- Modules --}}
    @foreach($modules as $module)
        <div class="card mb-3">
            <div class="card-body">
                <h5>Module {{ $module->module_no }} - {{ $module->title }}</h5>

                {{-- Add Sub Module --}}
                <form method="POST" action="{{ route('employee.submodules.store', $module->id) }}">
                    @csrf
                    <div class="row mb-2">
                        <div class="col">
                            <input type="text" name="sub_module_no" class="form-control" placeholder="Sub Module No" required>
                        </div>
                        <div class="col">
                            <input type="text" name="title" class="form-control" placeholder="Title" required>
                        </div>
                        <div class="col">
                            <button class="btn btn-success">Add</button>
                        </div>
                    </div>
                </form>

                {{-- Sub Modules --}}
                <ul>
                    @foreach($module->subModules as $sub)
                        <li>{{ $sub->sub_module_no }} - {{ $sub->title }}</li>
                    @endforeach
                </ul>

            </div>
        </div>
    @endforeach

</div>
@endsection