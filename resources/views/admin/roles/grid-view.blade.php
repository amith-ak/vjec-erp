@extends('layouts.admin.app') 
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-6">
        <h5 class="py-3 mb-4"><span class="text-muted fw-light">Configuration /</span> Roles  / Grid View</h5>
 
        </div>
        <div class="col-md-6">
            <button data-bs-target="#addRoleModal" data-bs-toggle="modal" class="btn btn-primary mb-2 text-nowrap add-new-role">Add New Role</button>
        </div>
    </div>
  
              
              <!-- Role cards -->
              <div class="row g-4">
                @foreach($roles as $role)
                    <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="card">
                        <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h6 class="fw-normal mb-2">@if($role->employeeRole->count() > 0 ) <strong> {{$role->employeeRole->count()}} </strong> @else <strong>
                            No
                            </strong> @endif Employees</h6>
                            <ul class="list-unstyled d-flex align-items-center avatar-group mb-0">
                                 @foreach($role->employeeRole as $employeeRole)
                                    <li
                                        data-bs-toggle="tooltip"
                                        data-popup="tooltip-custom"
                                        data-bs-placement="top"
                                        title="{{$employeeRole->viewEmployee->firstName}}&nbsp;{{$employeeRole->viewEmployee->lastName}}"
                                        class="avatar avatar-sm pull-up">
                                        <img class="rounded-circle" src="{{asset($employeeRole->viewEmployee->image)}}" alt="Avatar" />
                                    </li>
                                @endforeach
                           
                            </ul>
                        </div>
                        <div class="d-flex justify-content-between align-items-end mt-1">
                            <div class="role-heading">
                            <h5 class="mb-1">{{$role->title}}</h5>
                            <a
                                href="{{route('role-permissions.get', $role->id)}}"                                
                                class="btn btn-primary"
                                ><span><i class="fa fa-edit"></i></span></a
                            >
                            </div>
                            <a href="javascript:void(0);" class="text-muted"><i class="ti ti-copy ti-md"></i></a>
                        </div>
                        </div>
                    </div>
                    </div>
                @endforeach
               
                <div class="col-12">
                  <!-- Role Table -->
                  <div class="card">
                    <div class="card-datatable table-responsive">
                      <table class="datatables-users table border-top">
                        <thead>
                          <tr>
                            <th></th>
                            <th>Employee</th>
                            <th>Role</th>
                            <th>Department</th>
                            <th>Designation</th>
                            <th>Contact Details</th>
                            <th>Actions</th>
                          </tr>
                        </thead>
                      </table>
                    </div>
                  </div>
                  <!--/ Role Table -->
                </div>
              </div>
              <!--/ Role cards -->

              <!-- Add Role Modal -->
              <!-- Add Role Modal -->
              <div class="modal fade" id="addRoleModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-add-new-role">
                  <div class="modal-content p-3 p-md-5">
                    <button
                      type="button"
                      class="btn-close btn-pinned"
                      data-bs-dismiss="modal"
                      aria-label="Close"></button>
                    <div class="modal-body">
                      <div class="text-center mb-4">
                        <h3 class="role-title mb-2">Add New Role</h3>
                        <p class="text-muted">Set role permissions</p>
                      </div>
                      <!-- Add role form -->
                      <form  class="row g-3" method="post" action="{{route('role-permissions.assign')}}" enctype="multipart/form-data">
                        @csrf
                            @if ($errors->any())
                                <div class="alert alert-warning" role="alert">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <div class="col-12 mb-4">
                            <label class="form-label" for="modalRoleName">Role Name</label>
                            <input
                                type="text"
                                id="modalRoleName"
                                name="roleName"
                                class="form-control"
                                placeholder="Enter a role name"
                                tabindex="-1" />
                            </div>
                            <div class="mb-3 form-group">
                                <label for="slug">Slug</label>
                                <input type="text" id="slug" name="slug" class="form-control" placeholder="Generated slug" readonly>
                            </div>
                            <div class="col-12">
                            <h5>Role Permissions</h5>
                            <!-- Permission table -->
                            <div class="table-responsive">
                                <table class="table table-flush-spacing">
                                <tbody>
                                <tr>
                                    <td class="text-nowrap fw-medium">
                                    Select All
                                        <i
                                        class="ti ti-info-circle"
                                        data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="Allows a full access to the system"></i>
                                    </td>
                                    <td>
                                        <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="selectAll" />
                                        <label class="form-check-label" for="selectAll"> Select All </label>
                                        </div>
                                    </td>
                                    </tr>
                                    @foreach($modules as $module)
                                <tr>
                                        <td>
                                            {{$module->title}}
                                            <input type="hidden" name="moduleId[]" value="{{$module->id}}">
                                        </td>
                                        <td>
                                            <div class="form-group">
                                                <label>
                                                    <input type="checkbox" class="select-item" name="read[]" value="1"> Read
                                                </label>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="form-group">
                                                <label>
                                                    <input type="checkbox" class="select-item" name="write[]" value="1"> Write
                                                </label>
                                            </div>
                                            
                                        </td>
                                        <td>
                                            <div class="form-group">
                                                <label>
                                                    <input type="checkbox" class="select-item" name="update[]" value="1"> Update
                                                </label>
                                            </div>
                                        </td>
                                    
                                </tr>
                                    @endforeach
                                
                                </tbody>
                                </table>
                            </div>
                            <!-- Permission table -->
                            </div>
                            <div class="col-12 text-center mt-4">
                            <button type="submit" class="btn btn-primary me-sm-3 me-1">Submit</button>
                            <button
                                type="reset"
                                class="btn btn-label-secondary"
                                data-bs-dismiss="modal"
                                aria-label="Close">
                                Cancel
                            </button>
                            </div>
                      </form>
                      <!--/ Add role form -->
                    </div>
                  </div>
                </div>
              </div>
              <!--/ Add Role Modal -->

              <!-- / Add Role Modal -->
            </div>

@endsection
@section('custom-scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const selectAllCheckbox = document.getElementById('selectAll');
        const itemCheckboxes = document.querySelectorAll('.select-item');

        // Toggle all checkboxes when "Select All" is checked or unchecked
        selectAllCheckbox.addEventListener('change', function () {
            const isChecked = selectAllCheckbox.checked;
            itemCheckboxes.forEach(checkbox => {
                checkbox.checked = isChecked;
            });
        });

        // Uncheck "Select All" if any item checkbox is unchecked
        itemCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function () {
                if (!checkbox.checked) {
                    selectAllCheckbox.checked = false;
                }

                // Check "Select All" if all item checkboxes are checked
                const allChecked = Array.from(itemCheckboxes).every(cb => cb.checked);
                selectAllCheckbox.checked = allChecked;
            });
        });
    });
    document.addEventListener('DOMContentLoaded', function () {
        const titleInput = document.getElementById('modalRoleName');
        const slugInput = document.getElementById('slug');

        titleInput.addEventListener('input', function () {
            const title = titleInput.value;
            const slug = title
                .toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '') // Remove invalid characters
                .replace(/\s+/g, '_')        // Replace spaces with dashes
                .replace(/-+/g, '_');        // Remove multiple dashes
            slugInput.value = slug;
        });
    });
</script>
@endsection
