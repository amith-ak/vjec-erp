@extends('layouts.admin.app') 
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-6">
        <h5 class="py-3 mb-4"><span class="text-muted fw-light">Configuration /</span> Roles  / Grid View</h5>
 
        </div>
        <div class="col-md-6">
            <button data-bs-target="#addRoleModal" data-bs-toggle="modal" class="btn btn-primary mb-2 text-nowrap add-new-role" id="createNewType">Add New Role</button>
        </div>
    </div>
  
              
              <!-- Role cards -->
              <div class="row g-4">
                @foreach($roles as $role)
                    <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="card">
                        <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h6 class="fw-normal mb-2">Total 4 users</h6>
                            <ul class="list-unstyled d-flex align-items-center avatar-group mb-0">
                            <li
                                data-bs-toggle="tooltip"
                                data-popup="tooltip-custom"
                                data-bs-placement="top"
                                title="Vinnie Mostowy"
                                class="avatar avatar-sm pull-up">
                                <img class="rounded-circle" src="{{asset('assets/img/1.png')}}" alt="Avatar" />
                            </li>
                           
                            </ul>
                        </div>
                        <div class="d-flex justify-content-between align-items-end mt-1">
                            <div class="role-heading">
                            <h4 class="mb-1">{{$role->title}}</h4>
                            <a
                                href="{{route('roles.edit', $role->id)}}"
                                data-bs-toggle="modal"
                                data-bs-target="#addRoleModal"
                                class="role-edit-modal" id="editType"
                                ><span>Edit Role</span></a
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
                    <h3 class="role-title mb-2" id="modalTitle">Add New Role</h3>
                    <p class="text-muted">Set role permissions</p>
                </div>
                <!-- Add/Edit Role Form -->
                <form id="roleForm" class="row g-3" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="formMode" name="_method" value="POST"> <!-- Mode: POST for Add, PUT for Edit -->
                    <input type="hidden" id="roleId" name="roleId" value=""> <!-- Role ID for editing -->

                    <div class="col-12 mb-4">
                        <label class="form-label" for="modalRoleName">Role Name</label>
                        <input
                            type="text"
                            id="modalRoleName"
                            name="roleName"
                            class="form-control"
                            placeholder="Enter a role name"
                            tabindex="-1"
                        />
                    </div>

                    <div class="mb-3 form-group">
                        <label for="slug">Slug</label>
                        <input
                            type="text"
                            id="slug"
                            name="slug"
                            class="form-control"
                            placeholder="Generated slug"
                            readonly
                        />
                    </div>

                    <div class="col-12">
                        <h5>Role Permissions</h5>
                        <!-- Permission Table -->
                        <div class="table-responsive">
                            <table class="table table-flush-spacing">
                                <tbody>
                                    <tr>
                                        <td class="text-nowrap fw-medium">
                                            Select All
                                        </td>
                                        <td>
                                            <div class="form-check">
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    id="selectAll"
                                                />
                                                <label
                                                    class="form-check-label"
                                                    for="selectAll"
                                                > Select All </label>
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
                                            <div class="form-check">
                                                <label>
                                                    <input
                                                        type="checkbox"
                                                        class="select-item"
                                                        name="permissions[{{$module->id}}][read]"
                                                        value="1"
                                                    > Read
                                                </label>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="form-check">
                                                <label>
                                                    <input
                                                        type="checkbox"
                                                        class="select-item"
                                                        name="permissions[{{$module->id}}][write]"
                                                        value="1"
                                                    > Write
                                                </label>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="form-check">
                                                <label>
                                                    <input
                                                        type="checkbox"
                                                        class="select-item"
                                                        name="permissions[{{$module->id}}][update]"
                                                        value="1"
                                                    > Update
                                                </label>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <!-- Permission Table -->
                    </div>

                    <div class="col-12 text-center mt-4">
                    <button type="submit" class="btn btn-primary" id="savedata" value="create-type">Submit
                    </button>
                        <!-- <button type="submit" id="modalSubmit" class="btn btn-primary me-sm-3 me-1">Submit</button>
                        <button -->
                        <button  type="reset"
                            class="btn btn-label-secondary"
                            data-bs-dismiss="modal"
                            aria-label="Close">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

            
              <div class="modal fade" id="addRoleModal1" tabindex="-1" aria-hidden="true">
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
<!-- <script>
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
</script> -->

<script>
    document.addEventListener('DOMContentLoaded', function () {
    const addRoleModal = document.getElementById('addRoleModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalRoleName = document.getElementById('modalRoleName');
    const modalSlug = document.getElementById('slug');
    const formMode = document.getElementById('formMode');
    const roleForm = document.getElementById('roleForm');
    const modalSubmit = document.getElementById('modalSubmit');
    const roleIdField = document.getElementById('roleId');

    // Open modal for Add Role
    document.querySelector('.add-new-role').addEventListener('click', function () {
        modalTitle.textContent = 'Add New Role';
        modalRoleName.value = '';
        modalSlug.value = '';
        formMode.value = 'POST';
        roleForm.action = "{{ route('role-permissions.assign') }}";
        modalSubmit.textContent = 'Add Role';
        roleIdField.value = '';
    });

    // Open modal for Edit Role
    document.querySelectorAll('.role-edit-modal').forEach(button => {
        button.addEventListener('click', function () {
            const roleId = this.getAttribute('data-role-id');
            const roleName = this.getAttribute('data-role-name');
            const slug = this.getAttribute('data-slug');
            const permissions = JSON.parse(this.getAttribute('data-permissions')); // Pass permissions as JSON

            modalTitle.textContent = 'Update Role';
            modalRoleName.value    = roleName;
            modalSlug.value        = slug;
            formMode.value         = 'POST';
            roleForm.action = `admin/role/permissions/update/${roleId}`;
             modalSubmit.textContent = 'Update Role';
            roleIdField.value = roleId;

            // Set permissions
            document.querySelectorAll('.select-item').forEach(checkbox => {
                checkbox.checked = permissions[checkbox.name] || false;
            });
        });
    });

    // Slug generation logic
    modalRoleName.addEventListener('input', function () {
        const title = modalRoleName.value;
        const slug = title
            .toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '_')
            .replace(/-+/g, '_');
        modalSlug.value = slug;
    });
});

</script>
<script type="text/javascript">
  $(function () {
      // Set up AJAX for CSRF token
      $.ajaxSetup({
          headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
      });

     

      // Show the create new modal
      $('#createNewType').click(function () {
          $('#savedata').val("create-type");
          $('#id').val('');
          $('#typeForm').trigger("reset");
          $('#modelHeading').html("Create Role ");
          $('#ajaxModelexa').modal('show');
      });

      // Show the edit modal and populate the form with the current employee type data
      $('body').on('click', '.editType', function () {
          var id = $(this).data('id');
          $.get("{{ route('employeeTypes.index') }}" +'/' + id +'/edit', function (data) {
              $('#modelHeading').html("Update Role");
              $('#savedata').val("edit-type");
              $('#ajaxModelexa').modal('show');
              $('#id').val(data.id);
              $('#title').val(data.title);
              $('#category').val(data.category);
           
             
          })
      });
      $('#openModal').click(function() {
        $('#ajaxModelexa').show();
    });

    // Close the modal
    $('.close').click(function() {
        $('#ajaxModelexa').hide();
        clearErrors(); // Optional: Clear errors when closing
    });
   
      // Save or update the employee type when the form is submitted
      $('#savedata').click(function (e) {
          e.preventDefault();
          $(this).html('Saving...');

          $.ajax({
              data: $('#typeForm').serialize(),
              url: "{{ route('employeeTypes.store') }}", // Update this route as per your store method
              type: "POST",
              dataType: 'json',
              success: function (data) {
                  $('#typeForm').trigger("reset");
                  $('#ajaxModelexa').modal('hide');
                  table.draw(); // Reload the DataTable
                  $('#savedata').html('Save Type');
              },
           
            error: function(xhr) {
                // Handle error response
                var errors = xhr.responseJSON;
                if (errors.error) {
                    $('#responseMessage').html('<div class="alert alert-danger">' + errors.error + '</div>');
                } else if (errors.errors) {
                    // Handle validation errors
                    var errorHtml = '<ul>';
                    $.each(errors.errors, function(key, error) {
                        errorHtml += '<li>' + error + '</li>';
                    });
                    errorHtml += '</ul>';
                    $('#responseMessage').html('<div class="alert alert-danger">' + errorHtml + '</div>');
                }
            }
          });
      });

     
    

      
  });
</script>
@endsection
