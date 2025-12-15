<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompletnesStatus;
use App\Models\Employee;
use App\Models\Publication;
use Illuminate\Http\Request;

class EmployeePublicationController extends Controller
{
    public function create($id)
    {
        $employee  =  Employee::find($id);
        return view('admin.employee.add-publications',compact('employee'));

    }
    public function store(Request $request)
    {
        $candidate  =  Employee::find($request->employeeId);       
        if ($request->input('published') === 'YES') { 
            $request->validate([
                'published'                  => 'required|in:YES,NO',
                'publications.*.title'       => 'required|string|max:255',
                'publications.*.type'        => 'required|in:journal,conference',
                'indexing.*.type'            => 'required|string',
                'publications.*.scopusLink'  => 'nullable',
                'publications.*.scholarLink' => 'nullable',
                'publications.*.year'        => 'required|integer|digits:4|min:1900|max:' . date('Y'),
            ]);          
            foreach ($request->publications as $index => $publicationData) {
                $publication        =    new Publication();
                $publication->title        =    $publicationData['title'];
                $publication->type         =    $publicationData['type'];
                $publication->indexing     =    $request->indexing[$index]['type']; // Handle the indexing field
                $publication->scopus_link  =    $publicationData['scopusLink'];
                $publication->scholar_link =    $publicationData['scholarLink'];
                $publication->year         =    $publicationData['year'];
                $publication->employee_id  =    $candidate->id;
                $publication->status       =    0;
                $publication->save();                
            }
            if(CompletnesStatus::where('employee_id',$candidate->id)->where('title',"publications")->exists())
            {
               $completnesStatus = CompletnesStatus::where('employee_id',$candidate->id)->where('title',"publications")->first();
            }
            else
            {
               $completnesStatus = new CompletnesStatus();
            }
            $completnesStatus->employee_id     = $candidate->id;
            $completnesStatus->title   = "publications";
            $completnesStatus->status  = 1;
            $completnesStatus->save();
            
            return redirect('admin/employees/'.$candidate->id)->with('success', 'Publications saved successfully!');
         }
       

        return redirect()->back()->with('error', 'No publications were submitted.');
    }
    public function edit($id)
    {
        $publication    =     Publication::find($id);
        $employee       =     Employee::find($publication->employee_id);  
        return view('admin.employee.edit-publications',compact('employee','publication'));

    }
}
