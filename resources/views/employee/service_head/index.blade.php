@extends('layouts.employee.app')

@section('content')
<div class="container py-4">
    <h4>Service Head Requests</h4>

    {{-- Material Requests --}}
    <h5>Material Requests</h5>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th><th>Employee</th><th>Category</th><th>Subcategory</th><th>Item</th><th>Qty</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($materialRequests as $req)
                <tr>
                    <td>{{ $req->id }}</td>
                    <td>{{ $req->employee->name ?? 'N/A' }}</td>
                    <td>{{ $req->category->name ?? '' }}</td>
                    <td>{{ $req->subCategory->name ?? '' }}</td>
                    <td>{{ $req->item->item_name ?? '' }}</td>
                    <td>{{ $req->quantity }}</td>
                    <td>
                        <button 
                            class="btn btn-success btn-sm approve-btn" 
                            data-id="{{ $req->id }}" 
                            data-type="material">
                            Approve
                        </button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">No material requests pending.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- Purchase Requests --}}
    <h5 class="mt-4">Purchase Requests</h5>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th><th>Employee</th><th>Subcategory</th><th>Item Name</th><th>Qty</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($purchaseRequests as $req)
                <tr>
                    <td>{{ $req->id }}</td>
                    <td>{{ $req->employee->name ?? 'N/A' }}</td>
                    <td>{{ $req->subCategory->name ?? '' }}</td>
                    <td>{{ $req->item_name }}</td>
                    <td>{{ $req->quantity }}</td>
                    <td>
                        <button 
                            class="btn btn-success btn-sm approve-btn" 
                            data-id="{{ $req->id }}" 
                            data-type="purchase">
                            Approve
                        </button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">No purchase requests pending.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll('.approve-btn').forEach(button => {
        button.addEventListener('click', function () {
            let requestId = this.getAttribute('data-id');
            let type = this.getAttribute('data-type');

            Swal.fire({
                title: 'Approve Request',
                input: 'text',
                inputLabel: 'Enter your comments',
                inputPlaceholder: 'Write comments here...',
                showCancelButton: true,
                confirmButtonText: 'Approve',
                preConfirm: (comment) => {
                    if (!comment) {
                        Swal.showValidationMessage('Comments are required');
                        return false;
                    }
                    return comment;
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/employee/service-head/${type}/${requestId}/approve`, {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": "{{ csrf_token() }}",
                            "Content-Type": "application/json"
                        },
                        body: JSON.stringify({ comment: result.value })
                    })
                    .then(response => response.json())
                    .then(data => {
                        Swal.fire('Approved!', 'Your approval and comment were saved.', 'success')
                            .then(() => location.reload());
                    })
                    .catch(err => {
                        Swal.fire('Error!', 'Something went wrong.', 'error');
                    });
                }
            });
        });
    });
});
</script>
@endpush
