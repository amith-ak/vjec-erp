@extends('layouts.employee.app')

@section('content')
<div class="container py-4">
    <h4>New Material Request</h4>

    <form action="{{ route('material-requests.store') }}" method="POST">
        @csrf

        <!-- Request Type -->
        <div class="mb-3">
            <label>Request Type</label>
            <select name="request_type_id" id="requestType" class="form-select" required>
                <option value="">-- Select --</option>
                @foreach($requestTypes as $type)
                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Category -->
        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" id="category" class="form-select" required>
                <option value="">-- Select --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Subcategory -->
        <div class="mb-3">
            <label>Subcategory</label>
            <select name="sub_category_id" id="subcategory" class="form-select" required>
                <option value="">-- Select --</option>
            </select>
        </div>

        <!-- Item -->
        <div class="mb-3">
            <label>Item</label>
            <div class="d-flex">
                <select name="item_id" id="item" class="form-select me-2">
                    <option value="">-- Select --</option>
                </select>
                <button type="button" class="btn btn-primary" 
                    id="purchaseRequestBtn"
                    data-bs-toggle="modal" 
                    data-bs-target="#purchaseRequestModal">
                    Purchase Request
                </button>
            </div>
        </div>

        <!-- Quantity -->
        <div class="mb-3">
            <label>Quantity</label>
            <input type="number" name="quantity" class="form-control" min="1" required>
        </div>

        <button type="submit" class="btn btn-success">Forward Request</button>
    </form>
</div>

{{-- Purchase Request Modal --}}
@include('employee.purchase_requests.modal')
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    console.log("✅ jQuery loaded");

    // Load Subcategories when Category changes
    $('#category').on('change', function () {
        let categoryId = $(this).val();
        console.log("Category selected:", categoryId);

        $('#subcategory').empty().append('<option value="">-- Select --</option>');

        if (categoryId) {
            $.get(`/employee/api/subcategories/${categoryId}`, function (data) {
                console.log("Subcategory API response:", data);

                if (data.length > 0) {
                    data.forEach(sc => {
                        $('#subcategory').append(`<option value="${sc.id}">${sc.name}</option>`);
                    });
                } else {
                    console.warn("⚠ No subcategories found for this category");
                }
            }).fail(function () {
                console.error("❌ Failed to load subcategories");
            });
        }
    });

    // Load Items when Subcategory changes
    // Load Items when Subcategory changes
    $('#subcategory').on('change', function () {
        let subcatId = $(this).val();
        console.log("Subcategory selected:", subcatId);

        $('#item').empty().append('<option value="">-- Select --</option>');

        if (subcatId) {
            $.get(`/employee/api/items/${subcatId}`, function (data) {
                console.log("Item API response:", data);

                if (data.length > 0) {
                    data.forEach(it => {
                        $('#item').append(`<option value="${it.id}">${it.item_name}</option>`);
                    });
                } else {
                    // ⚠️ No items → alert + open purchase request modal
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Items Found',
                        text: 'There are no items under this subcategory. Please create a purchase request.',
                        confirmButtonText: 'Create Request'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Auto-fill modal fields
                            let requestTypeText = $('#requestType option:selected').text();
                            let requestTypeId = $('#requestType').val();

                            let categoryText = $('#category option:selected').text();
                            let categoryId = $('#category').val();

                            let subcatText = $('#subcategory option:selected').text();
                            let subcatId = $('#subcategory').val();

                            $('#modal_request_type').val(requestTypeText);
                            $('#modal_category').val(categoryText);
                            $('#modal_subcategory').val(subcatText);

                            $('#hidden_request_type').val(requestTypeId);
                            $('#hidden_category').val(categoryId);
                            $('#hidden_subcategory').val(subcatId);

                            // Open modal
                            $('#purchaseRequestModal').modal('show');
                        }
                    });
                }
            }).fail(function () {
                console.error("❌ Failed to load items");
            });
        }
    });


    // ✅ Fill modal fields when Purchase Request button is clicked
    $('#purchaseRequestBtn').on('click', function () {
        let requestTypeText = $('#requestType option:selected').text();
        let requestTypeId = $('#requestType').val();

        let categoryText = $('#category option:selected').text();
        let categoryId = $('#category').val();

        let subcatText = $('#subcategory option:selected').text();
        let subcatId = $('#subcategory').val();

        // Show in modal readonly inputs
        $('#modal_request_type').val(requestTypeText);
        $('#modal_category').val(categoryText);
        $('#modal_subcategory').val(subcatText);

        // Store hidden IDs for submission
        $('#hidden_request_type').val(requestTypeId);
        $('#hidden_category').val(categoryId);
        $('#hidden_subcategory').val(subcatId);
    });

});
</script>
@endpush
