<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmployeeRole;
use App\Models\Module;
use App\Models\ModulePermission;
use App\Models\Role;
use App\Models\RolePermission;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Yajra\DataTables\Facades\DataTables;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $modelname = 'Role';
        if ($request->ajax()) {
            $roles = Role::all();
    
            return DataTables::of($roles)
                ->addIndexColumn()
                ->addColumn('title', function ($role) {
                    return $role->title; // Display title
                })
                ->addColumn('slug', function ($role) {
                    return $role->slug; // Display title
                })
                ->addColumn('status', function($row) use ($modelname) {
                    $checked    =    $row->status == 1 ? 'checked' : '';
                    $statusText =    $row->status == 1 ? 'Active' : 'Inactive';
                    return '<div class="demo-vertical-spacing">
                                <label class="switch">
                                    <input type="checkbox" data-model="'.$modelname.'" class="switch-input is-valid status-toggle" data-id="'.$row->id.'" '.$checked.'>
                                    <span class="switch-toggle-slider">
                                        <span class="switch-on"></span>
                                        <span class="switch-off"></span>
                                    </span>
                                    <span class="switch-label">'.$statusText.'</span>
                                </label>
                            </div>';
                })              
                ->addColumn('action', function ($role) {
                    $editRoute = route('roles.edit', $role->id);                
                    $btn = "<a href='{$editRoute}' class='editBranch btn btn-primary btn-sm' style='margin-right: 3px;'>Edit</a>";
                    $btn .= "<a href='" . route('role-permissions.get', $role->id) . "' class='btn btn-success btn-sm' style='margin-right: 3px;'>Permissions</a>";
                    $btn .= "<a href='" . route('employees.view', $role->id) . "' class='btn btn-info btn-sm'>View</a>";
                
                    return $btn;
                })
                ->rawColumns(['status', 'action']) // Allow HTML for status and action columns
                ->make(true);
        }
    
        return view('admin.roles.index');
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.roles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'             => 'required|string|max:200|unique:branches',
            'slug'              => 'required|string|max:200',                
        ]);
        $requests = [
            'title'            =>  $request->title,   
            'slug'             =>  $request->slug,       
            'status'           =>  1,   
        ];
        Role::create($requests);
        Alert::success('Success', 'Updated Successfully');
        return redirect()->route('roles.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $role   =   Role::find($id);
        return view('admin.roles.edit',compact('role'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
    
        $request->validate([
            'title' => 'required|string|max:200|unique:roles,title,' . $id, // Ensure unique title, excluding current policy type
        ]);
    
        $role = Role::findOrFail($id);  
        $role->update([
            'title'  => $request->title,
            'slug'   => $request->slug,
            'status' => $request->status ?? $role->status, // Keep current status if not provided
        ]);
    
        Alert::success('Success', 'Updated successfully');
    
        return redirect()->route('roles.index');
    }
    public function gridView(Request $request)
    {  
        $modules  =  Module::where('status',1)->get();       
        $roles    =  Role::all();
        return view('admin.roles.grid-view',compact('roles','modules')); 

    }
    public function addPermissions($id)
    {
        $role     =  Role::find($id);
        $modules  =  Module::where('status',1)->get();
        return view('admin.roles.view-permissions',compact('role','modules')); 
    }
    public function rolePermissionbbb_s(Request $request)
    {
        $validated = $request->validate([
            'roleName'      => 'required|string|max:255', 
            'slug'          => 'required|string|max:255', 
            'moduleId'      => 'required|array|min:1',   
            'moduleId.*'    => 'integer|exists:modules,id',
            'read'          => 'nullable|array',         
            'read.*'        => 'in:1',                  
            'write.*'       => 'in:1',                  
            'update'        => 'nullable|array',
            'update.*'      => 'in:1',                  
        ],
        [
            'roleName.required' => 'The Role Name is required.',
            'moduleId.required' => 'Please select at least one module.',
            'moduleId.*.exists' => 'Selected module does not exist.',
        ]);

        $role =  Role::firstOrNew(['title' => $request->roleName]);
        $role->title    =    $request->roleName;
        $role->slug     =    $request->slug;
        $role->status   =    1;
        $role->save();

        $read[]   =  $request->read;
        $write[]  =  $request->write;
        $edit[]   =  $request->edit;
        $moduleIds =  $request->moduleId;
    }

   
    public function rolePermissions(Request $request)
    {
        $validated = $request->validate([
            'roleName'      => 'required|string|max:255', 
            'slug'          => 'required|string|max:255', 
            'moduleId'      => 'required|array|min:1',   
            'moduleId.*'    => 'integer|exists:modules,id',
            'read'          => 'nullable|array',         
            'read.*'        => 'in:1',                  
            'write.*'       => 'in:1',                  
            'update'        => 'nullable|array',
            'update.*'      => 'in:1',                  
        ],
        [
            'roleName.required' => 'The Role Name is required.',
            'moduleId.required' => 'Please select at least one module.',
            'moduleId.*.exists' => 'Selected module does not exist.',
        ]);

        $role =  Role::firstOrNew(['title' => $request->roleName]);
        $role->title    =    $request->roleName;
        $role->slug     =    $request->slug;
        $role->status   =    1;
        $role->save();

        foreach ($validated['moduleId'] as $index => $moduleId) {
            $permissions = [
               'read'  => isset($request->read[$index]) ? 1 : 0,
               'write' => isset($request->write[$index]) ? 1 : 0,
               'edit'  => isset($request->update[$index]) ? 1 : 0,
           ];
         
            RolePermission::updateOrCreate(
               ['role_id' => $role->id, 'module_id' => $moduleId],
               array_merge($permissions, ['status' => 1]) // Set status to 1
           );
       }    
      
        return redirect()->back()->with('success', 'Role permissions assigned successfully.');
    }
    public function getrolePermissions($id)
    {
        $role     =  Role::find($id);
        $modules  =  Module::where('status',1)->get();  
        return view('admin.roles.edit-role-permissions',compact('role','modules')); 
   
    }
    public function updaterolePermissions(Request $request,$id)
    {
        
        $validated = $request->validate([
            'roleName'      => 'required|string|max:255', 
            'slug'          => 'required|string|max:255', 
            'moduleId'      => 'required|array|min:1',   
            'moduleId.*'    => 'integer|exists:modules,id',
            'read'          => 'nullable|array',         
            'read.*'        => 'in:1',                  
            'write.*'       => 'in:1',                  
            'update'        => 'nullable|array',
            'update.*'      => 'in:1',                  
        ],
        [
            'roleName.required' => 'The Role Name is required.',
            'moduleId.required' => 'Please select at least one module.',
            'moduleId.*.exists' => 'Selected module does not exist.',
        ]);
        $role     =  Role::find($id);
        $role->title    =    $request->roleName;
        $role->slug     =    $request->slug;       
        $role->save();
        if(RolePermission::where('role_id',$role->id)->exists())
        {
            $rolePermissions = RolePermission::where('role_id',$role->id)->get();
            foreach($rolePermissions as $rolePermission)
            {
                $rolePermission->delete(); 
            }           
    
        }
        foreach ($validated['moduleId'] as $index => $moduleId) {
            $permissions = [
               'read'  => isset($request->read[$index]) ? 1 : 0,
               'write' => isset($request->write[$index]) ? 1 : 0,
               'edit'  => isset($request->update[$index]) ? 1 : 0,
           ];
         
            RolePermission::updateOrCreate(
               ['role_id' => $role->id, 'module_id' => $moduleId],
               array_merge($permissions, ['status' => 1]) // Set status to 1
           );
       }       
       return redirect()->back()->with('success', 'Role and permissions updated successfully.');
 
        
    }
    public function viewEmployees($id)
    {
        $role        =  Role::findorfail($id);
        $empRoles    =  EmployeeRole::where('role_id',$role->id)->get();
        return view('admin.roles.view-employees',compact('role','empRoles')); 
   
    }
 
   


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
