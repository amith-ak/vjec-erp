@extends('layouts.stock.app')

@section('content')
<div class="container-fluid py-4">
    <h4>{{ isset($supplier) ? 'Edit' : 'Add' }} Supplier</h4>

    <form action="{{ isset($supplier) ? route('suppliers.update', $supplier->id) : route('suppliers.store') }}" method="POST">
        @csrf
        @if(isset($supplier)) @method('PUT') @endif

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ $supplier->name ?? old('name') }}" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $supplier->email ?? old('email') }}">
        </div>

        <div class="mb-3">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ $supplier->phone ?? old('phone') }}">
        </div>

        <div class="mb-3">
            <label>Address</label>
            <textarea name="address" class="form-control">{{ $supplier->address ?? old('address') }}</textarea>
        </div>

        <div class="mb-3">
            <label>Tax ID</label>
            <input type="text" name="tax_id" class="form-control" value="{{ $supplier->tax_id ?? old('tax_id') }}">
        </div>

        <div class="mb-3">
            <label>Website</label>
            <input type="url" name="website" class="form-control" value="{{ $supplier->website ?? old('website') }}">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="active" {{ (isset($supplier) && $supplier->status == 'active') ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ (isset($supplier) && $supplier->status == 'inactive') ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <button class="btn btn-primary">{{ isset($supplier) ? 'Update' : 'Save' }}</button>
        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
