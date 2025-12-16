@extends('layouts.employee.app')

@section('content')
<div class="container py-4">
    <h4>New Purchase Request</h4>

    <form action="{{ route('purchase_requests.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Request Type --}}
        <div class="mb-3">
            <label>Request Type</label>
            <select name="request_type_id" class="form-select" required>
                <option value="">-- Select Request Type --</option>
                @foreach($requestTypes as $type)
                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Category --}}
        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" id="category" class="form-select" required>
                <option value="">-- Select Category --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Subcategory --}}
        <div class="mb-3">
            <label>Subcategory</label>
            <select name="subcategories_id" id="subcategories" class="form-select" required>
                <option value="">-- Select Subcategory --</option>
            </select>
        </div>

        {{-- Item Name --}}
        <div class="mb-3">
            <label>Item Name</label>
            <input type="text" name="item_name" class="form-control" placeholder="Enter Item Name" required>
        </div>

        {{-- Quantity --}}
        <div class="mb-3">
            <label>Quantity</label>
            <input type="number" name="quantity" class="form-control" min="1" required>
        </div>

        {{-- Price per Unit --}}
        <div class="mb-3">
            <label>Price per Unit</label>
            <input type="number" name="price_per_unit" class="form-control" step="0.01">
        </div>

        {{-- Total Amount --}}
        <div class="mb-3">
            <label>Total Amount</label>
            <input type="number" name="total_amount" class="form-control" step="0.01">
        </div>

        {{-- Budget Copy --}}
        <div class="mb-3">
            <label>Budget Copy</label>
            <input type="file" name="budget_copy" class="form-control" accept="application/pdf,image/*" required>
        </div>

        {{-- Justification Note --}}
        <div class="mb-3">
            <label>Justification Note</label>
            <input type="file" name="justification_note" class="form-control" accept="application/pdf,image/*">
        </div>

        {{-- Submit --}}
        <div class="mb-3">
            <button type="submit" class="btn btn-success">Submit Purchase Request</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function(){
    // Dynamic Subcategory loading
    $('#category').change(function(){
        let categoryId = $(this).val();
        if(categoryId){
            $.ajax({
                url: '/api/subcategories/' + categoryId,
                type: 'GET',
                success: function(data){
                    $('#subcategories').empty().append('<option value="">-- Select Subcategory --</option>');
                    $.each(data, function(key, subcat){
                        $('#subcategories').append('<option value="'+subcat.id+'">'+subcat.name+'</option>');
                    });
                }
            });
        }
    });
});
</script>
@endpush
