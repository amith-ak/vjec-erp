@extends('layouts.employee.app')

@section('content')
<div class="container py-4">
    <h4>Pending Approvals</h4>
    <table class="table table-bordered">
        <thead>
            <tr><th>ID</th><th>Type</th><th>Approver Role</th><th>Action</th></tr>
        </thead>
        <tbody>
            @foreach($approvals as $ap)
                <tr>
                    <td>{{ $ap->id }}</td>
                    <td>{{ class_basename($ap->approvable_type) }}</td>
                    <td>{{ ucfirst($ap->role) }}</td>
                    <td>
                        <form action="{{ route('approvals.approve',$ap->id) }}" method="POST" class="d-inline">
                            @csrf <button class="btn btn-success btn-sm">Approve</button>
                        </form>
                        <form action="{{ route('approvals.reject',$ap->id) }}" method="POST" class="d-inline">
                            @csrf 
                            <input type="text" name="remarks" placeholder="Reason" required>
                            <button class="btn btn-danger btn-sm">Reject</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
