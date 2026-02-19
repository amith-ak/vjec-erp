<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Scheme;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
class SchemeController extends Controller
{
    
    public function index()
    {
        $schemes = Scheme::with('academicBatches')->get();
        return view('admin.schemes.index', compact('schemes'));
    }


    public function create()
    {
        return view('admin.schemes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'effectiveYear'  => 'required|string|max:100'
        ]);

        $scheme  =  new Scheme();
        $scheme->title = $request->title;
        $scheme->effectiveYear = $request->effectiveYear;
        $scheme->status = 1; 
        $scheme->save();
        Alert::success('Success', 'Scheme created successfully');
        return redirect('admin/scheme');
    }
    public function toggleStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:schemes,id',
            'status' => 'required|boolean'
        ]);

        Scheme::where('id', $request->id)
            ->update(['status' => $request->status]);

        return response()->json(['success' => true]);
    }
    public function edit(Scheme $scheme)
    {
        return view('admin.schemes.edit', compact('scheme'));
    }

    public function update(Request $request, Scheme $scheme)
    {
        $scheme->update($request->only(['title', 'effectiveYear']));
        
        Alert::success('Success', 'Scheme updated successfully');
        return redirect('admin/scheme');
    }

    public function destroy(Scheme $scheme)
    {
        $scheme->delete();
        Alert::success('Success', 'Scheme deleted successfully');
        return redirect('admin/scheme');
    }

}