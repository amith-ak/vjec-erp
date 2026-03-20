@extends('layouts.admin.app')
@section('content')
<style>
  .switch {
    cursor: pointer !important;
  }

  .switch-input {
    pointer-events: auto !important;
    cursor: pointer !important;
  }

  .switch-toggle-slider {
    pointer-events: none !important;
  }
</style>
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0">

        <li class="breadcrumb-item">
          <a href="{{ url('admin/configurations') }}">
            <i class="icon-base ti tabler-settings-cog me-1"></i>Configurations</a>
        </li>

        <li class="breadcrumb-item active" aria-current="page">
          Employee Types
        </li>
      </ol>
    </nav>
    <a href="{{ url('admin/configurations') }}" class="btn btn-sm btn-outline-secondary">
      <i class="icon-base ti tabler-chevron-left me-1"></i>Back
    </a>
  </div>
  <div class="row">
    <div class="col-md-12 m-1 ">
      <a class="btn btn-info text-white float-end" data-bs-toggle="offcanvas" data-bs-target="#addEmpTypeCanvas">
        Add New
      </a>
    </div>
  </div>
  <div class="offcanvas offcanvas-end {{ $errors->any() ? 'show' : '' }}" id="addEmpTypeCanvas" tabindex="-1"
    style="{{ $errors->any() ? 'visibility:visible;' : '' }}">
    <div class="offcanvas-header border-bottom">
      <h5 class="offcanvas-title">Add Employee Type</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">

      <form action="{{route('employeeTypes.store')}}" method="post" name="typeForm" class="form-horizontal" enctype="multipart/form-data">
        {{csrf_field()}}

        <input type="hidden" name="id" id="id">
        <div class="mb-3">
          <label for="title">Title<span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="title" name="title" placeholder="Enter Type" value="{{old('title')}}" required>
          @error('title')
          <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>
        <div class="mb-3">
          <label for="code">Code<span class="text-danger">*</span></label>
          <input type="text" class="form-control" id="code" name="code" placeholder="Enter code" value="{{old('code')}}" required>
          @error('code')
          <small class="text-danger">{{ $message }}</small>
          @enderror

        </div>
        <div class="mb-3">
          <label for="staff_type">Staff Type</label>
          <select name="staff_type" id="staff_type" class="form-control">
            <option value="">-- Select --</option>
            <option value="academic">Academic Staff</option>
            <option value="non_academic">Non-Academic Staff</option>
          </select>
          @error('staff_type')
          <small class="text-danger">{{ $message }}</small>
          @enderror
        </div>
        <div class="d-flex justify-content-end gap-2 mt-3">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="offcanvas">Back</button>
          <button type="submit" class="btn btn-primary me-2">Save</button>
        </div>

      </form>
    </div>
  </div>
  <!-- customers List Table -->
  <div class="row">
    <div class="col-xl-12 ">
      <div class="card">
        <div class="card-body">
          <div class="card-datatable table-responsive pt-0">
            <table class="datatables-basic table border-top" id="employeetypesTable">
              <thead>
                <tr>
                  <th>#</th>
                  <th>type</th>
                  <th>Code</th>
                  <th>Category</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @forelse($types as $item)
                <tr>
                  <td>{{ $loop->iteration }}</td>
                  <td>{{ $item->title }}</td>
                  <td>{{ $item->code }}</td>
                  <td>
                    @if($item->staff_type == 'academic')
                    <span class="badge bg-label-primary">Academic Staff</span>
                    @elseif($item->staff_type == 'non_academic')
                    <span class="badge bg-label-secondary">Non-Academic Staff</span>
                    @endif
                  </td>
                  <td>
                    <div class="d-inline-flex">
                      <label class="switch switch-success gap-2 mb-0">
                        <input type="checkbox" class="switch-input empType-toggle"
                          data-id="{{ $item->id }}" data-target="status-{{ $item->id }}"
                          {{ $item->status ? 'checked' : '' }}>

                        <span class="switch-toggle-slider">
                          <span class="switch-on"></span>
                          <span class="switch-off"></span>
                        </span>

                        <span id="status-{{ $item->id }}"
                          class="switch-label {{ $item->status ? 'text-success' : 'text-warning' }}">
                          {{ $item->status ? 'Active' : 'Inactive' }}
                        </span>
                      </label>
                    </div>
                  </td>
                  <td>
                    <button class="btn btn-sm btn-primary editEmpTypeBtn"
                      data-id="{{ $item->id }}">
                      Edit
                    </button>

                    <form action="{{ route('employeeTypes.destroy', $item->id) }}" method="POST"
                      style="display:inline;">
                      @csrf
                      @method('DELETE')
                      <button class="btn btn-sm btn-danger"
                        onclick="return confirm('Do you really want to delete this type?')">
                        Delete
                      </button>
                    </form>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="7" class="text-center">No Employee Type found</td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="offcanvas offcanvas-end" id="editEmpTypeCanvas" tabindex="-1">
  <div class="offcanvas-header border-bottom">
    <h5 class="offcanvas-title">Update Employee Type</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
  </div>

  <div class="offcanvas-body">
    <form id="editEmpTypeForm" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label>Title</label>
        <input type="text" id="edit_title" name="title"
          class="form-control @error('title') is-invalid @enderror">

        @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label>Code</label>
        <input type="text" id="edit_code" name="code"
          class="form-control @error('code') is-invalid @enderror">

        @error('code')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label>Staff Type</label>
        <select id="edit_staff_type" name="staff_type"
          class="form-control @error('staff_type') is-invalid @enderror">
          <option value="">-- Select --</option>
          <option value="academic">Academic Staff</option>
          <option value="non_academic">Non-Academic Staff</option>
        </select>

        @error('staff_type')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <div class="d-flex justify-content-end gap-2 mt-3">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="offcanvas">Back</button>
        <button type="submit" class="btn btn-primary">Update</button>
      </div>
    </form>
  </div>
</div>
@endsection
@section('custom-scripts')
<!-- <script src="{{asset('assets/js/employeetypes.js')}}"></script>     -->

<script>
  $(document).ready(function() {
    $('#employeetypesTable').DataTable({
      paging: true,
      searching: true,
      ordering: true,

      lengthChange: true, // MUST be true
      info: false, // hide "Showing X to Y..."

      pageLength: 20,
      lengthMenu: [10, 20, 50, 100], // 👈 IMPORTANT

      dom: "<'row mb-2'<'col-md-6'l><'col-md-6 d-flex justify-content-end'f>>" +
        "rt" +
        "<'row mt-2'<'col-md-6'i><'col-md-6 d-flex justify-content-end'p>>",

      columnDefs: [{
        targets: [0, 3],
        orderable: false
      }]
    });
  });
  /* STOP DataTables from hijacking switch clicks */
  document.addEventListener('click', function(e) {
    if (e.target.classList.contains('empType-toggle')) {
      e.stopPropagation();
    }
  });

  /* Toggle status */
  document.addEventListener('change', function(e) {

    if (!e.target.classList.contains('empType-toggle')) return;

    const toggle = e.target;
    const id = toggle.dataset.id;
    const status = toggle.checked ? 1 : 0;
    const label = document.getElementById(toggle.dataset.target);

    toggle.disabled = true;

    fetch("{{ route('employeeTypes.toggle-status') }}", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute('content')
        },
        body: JSON.stringify({
          id,
          status
        })
      })
      .then(async res => {
        const data = await res.json();

        //  Only handle error
        if (!res.ok || !data.success) {
          throw new Error(data.message);
        }

        //  Silent success (no alert)
        label.textContent = status ? 'Active' : 'Inactive';
        label.classList.remove('text-success', 'text-warning');
        label.classList.add(status ? 'text-success' : 'text-warning');
      })
      .catch(err => {

        //  rollback toggle
        toggle.checked = !status;

        label.textContent = status ? 'Inactive' : 'Active';
        label.classList.remove('text-success', 'text-warning');
        label.classList.add(status ? 'text-warning' : 'text-success');

        //  ONLY error alert
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: err.message
        });
      })
      .finally(() => toggle.disabled = false);

  });
  //update offcanvas
  $(document).on('click', '.editEmpTypeBtn', function() {

    const id = $(this).data('id');

    // ✅ OPEN immediately
    const offcanvas = new bootstrap.Offcanvas(document.getElementById('editEmpTypeCanvas'));
    offcanvas.show();

    // Optional: clear old data / show loading
    $('#edit_title').val('Loading...');
    $('#edit_code').val('');
    $('#edit_staff_type').val('');

    // ✅ Then fetch data
    fetch(`/admin/employeeTypes/${id}/edit`)
      .then(res => {
        if (!res.ok) throw new Error('Request failed');
        return res.json();
      })
      .then(data => {

        // Fill data
        $('#edit_title').val(data.title);
        $('#edit_code').val(data.code);
        $('#edit_staff_type').val(data.staff_type);

        // Set form action
        $('#editEmpTypeForm').attr('action', `/admin/employeeTypes/${id}`);
      })
      .catch(err => {
        console.error(err);
        alert('Failed to load data');
      });

  });
  //Delete alert
  $('.deleteBtn').on('click', function(e) {
    e.preventDefault();

    let form = $(this).closest('form');

    Swal.fire({
      title: 'Are you sure?',
      text: "You want to delete this Employee Type!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        form.submit();
      }
    });
  });
</script>
@endsection