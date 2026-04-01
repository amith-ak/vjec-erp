<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Correlation;
use Illuminate\Http\Request;

class CorrelationController extends Controller
{
    public function index()
    {
        $correlations = Correlation::all();
        return view('admin.correlations.index', compact('correlations'));
    }



    public function store(Request $request)
    {
        $request->validate([
            'value' => 'required|integer',
            'correlation' => 'required',
        ]);

        Correlation::create([
            'value' => $request->value,
            'correlation' => $request->correlation,
        ]);

        return redirect()->route('correlations.index')
            ->with('success', 'Correlation created successfully');
    }
    public function edit(Correlation $correlation)
    {
        return response()->json($correlation);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'value' => 'required|integer',
            'correlation' => 'required',
        ]);

        $correlation = Correlation::findOrFail($id);
        $correlation->update($request->all());

        return redirect()->route('correlations.index')
            ->with('success', 'Updated successfully');
    }

    public function destroy(Request $request, $id)
    {
        $correlation = Correlation::findOrFail($id);

        $isUsed = $correlation->coPos()->exists();

        if ($isUsed && !$request->force) {
            return response()->json([
                'used' => true,
                'message' => 'This correlation is already used in CO-PO mapping.'
            ]);
        }


        $correlation->delete();

        return response()->json([
            'used' => false,
            'message' => 'Correlation deleted successfully.'
        ]);
    }
}
