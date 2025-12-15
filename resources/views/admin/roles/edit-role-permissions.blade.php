@extends('layouts.admin.app')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-md-6">
        <h4 class="py-3 mb-4"><span class="text-muted fw-light">Configuration /</span> Roles & Permissions / Update</h4>
  
        </div>
        <div class="col-md-6">
          
        </div>
    </div>
     
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Update Roles & Permissions</h5>
        </div>
        <div class="card-body">
            <div class="col-md-12">
            <form  class="row g-3" method="post" action="{{route('role-permissions.update',$role->id)}}" enctype="multipart/form-data">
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
                                value = "{{$role->title}}"
                                placeholder="Enter a role name"
                                tabindex="-1" />
                            </div>
                            <div class="mb-3 form-group">
                                <label for="slug">Slug</label>
                                <input type="text" id="slug" name="slug" class="form-control" placeholder="Generated slug"   value = "{{$role->slug}}" readonly>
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
                                    <?php
                                    if(App\Models\RolePermission::where('role_id',$role->id)->where('module_id',$module->id)->exists())
                                    {
                                        $rolePermission  = App\Models\RolePermission::where('role_id',$role->id)->where('module_id',$module->id)->first();
                                    }
                                    else
                                    {
                                        $rolePermission = null;
                                    }

                                    ?>
                                       
                                        <tr>
                                                <td>
                                                    {{$module->title}}
                                                    <input type="hidden" name="moduleId[]" value="{{$module->id}}">
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <label>
                                                            <input type="checkbox" class="select-item" name="read[]" value="1" @if($rolePermission && $rolePermission->read == 1) checked @endif > View
                                                        </label>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <label>
                                                            <input type="checkbox" class="select-item" name="write[]" value="1" @if($rolePermission && $rolePermission->write == 1) checked @endif> Create
                                                        </label>
                                                    </div>
                                                    
                                                </td>
                                                <td>
                                                    <div class="form-group">
                                                        <label>
                                                            <input type="checkbox" class="select-item" name="update[]" value="1" @if($rolePermission && $rolePermission->edit == 1) checked @endif> Update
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
                           
                            </div>
            </form>
            </div>
            
        </div>
        <div class="card-footer">
        <div class="row">
        <div class="col-md-6">
        <a href="{{url('admin/roles/gridView')}}" class="btn btn-primary" >Grid view</a>
          
        </div>
        <div class="col-md-6">
            <a href="{{url('admin/roles')}}" class="btn btn-primary" style="float:right;" >List view</a>
      
        </div>
    </div>
        </div>
    </div>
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