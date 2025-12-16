@extends('layouts.stock.app')

@section('content')
<div class="container">
    <h4>Assign Item to Department/Location</h4>
    <form action="{{ route('assignments.store') }}" method="POST">
        @csrf

        <div class="row mb-3">
            <div class="col-md-6">
                <label>Item</label>
                <select name="purchase_id" class="form-control" required>
                    <option value="">--Select Item--</option>
                    @foreach($purchases as $item)
                        <option value="{{ $item->id }}">{{ $item->item_name }} (Stock: {{ $item->current_stock_count }})</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label>Category</label>
                <select name="category_id" class="form-control" required>
                    <option value="">--Select Category--</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label>Department</label>
                <select name="department_id" class="form-control" required>
                    <option value="">--Select Department--</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->title }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label>Location</label>
                <select name="location_id" class="form-control" required>
                    <option value="">--Select Location--</option>
                    @foreach($locations as $loc)
                        <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label>Quantity</label>
            <input type="number" name="quantity" class="form-control" required>
        </div>

        <button class="btn btn-primary">Assign</button>
    </form>
</div>
@endsection
