<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Degree;
use App\Models\PhdSpecialization;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class PhDSpecializationController extends Controller{
    public function index(Request $request){
        $specializations = PhdSpecialization::all();
        $degrees          = Degree::where('degree_type_flag',0)->get();
        return view('admin.phDSpecialization.index',compact('specializations','degrees'));
    }
    
    public function store(Request $request){
         $request->validate([
            'degree_id'         => 'required',
            'title'             => 'required|string|max:200|unique:phd_specializations',

        ]);
        $requests = [
            'degree_id'        => $request->degree_id,
            'title'            =>  $request->title,
            'status'           =>  1,
        ];
        PhdSpecialization::create($requests);
        Alert::success('Success', 'Added Successfully');
        return redirect()->route('phDSpecialization.index');
    }
   public function update(Request $request, PhdSpecialization $phDSpecialization)
    {
        $request->validate([
            'degree_id' => 'required',
            'title' => 'required|string|max:200|unique:phd_specializations,title,' . $phDSpecialization->id,
        ]);

        $phDSpecialization->update([
            'degree_id' => $request->degree_id,
            'title'     => $request->title,
        ]);

        Alert::success('Success', 'Updated Successfully');
        return redirect()->route('phDSpecialization.index');
    }
}
?>