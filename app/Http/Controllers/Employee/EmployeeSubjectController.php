<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EmployeeSubject;
use App\Models\Subject;
use App\Models\SubjectModule;
use App\Models\SubjectSubModule;
use Illuminate\Support\Facades\Auth;

class EmployeeSubjectController extends Controller
{
    /**
     * ✅ Get logged-in employee safely
     */
    private function employee()
    {
        return Auth::user()->employee ?? abort(403, 'Employee not found');
    }

    /**
     * ✅ Check if subject belongs to employee
     */
    private function ensureAssignedSubject($subjectId)
    {
        $exists = EmployeeSubject::where('employee_id', $this->employee()->id)
            ->whereHas('branchSemesterSubject', function ($q) use ($subjectId) {
                $q->where('subject_id', $subjectId);
            })
            ->exists();

        if (!$exists) {
            abort(403, 'Unauthorized subject access');
        }

        return Subject::findOrFail($subjectId);
    }

    /**
     * 📌 INDEX - Show assigned subjects
     */
    public function index()
    {
        $employeeId = $this->employee()->id;

        $subjects = EmployeeSubject::with('branchSemesterSubject.subject')
            ->where('employee_id', $employeeId)
            ->get();

        return view('employee.subjects.index', compact('subjects'));
    }

    /**
     * 📌 SHOW - Modules + Submodules
     */
    public function show($subjectId)
    {
        $subject = $this->ensureAssignedSubject($subjectId);

        $modules = SubjectModule::with('subModules')
            ->where('subject_id', $subject->id)
            ->get();

        return view('employee.subjects.show', compact('subject', 'modules'));
    }

    /**
     * 📌 STORE MODULE
     */
    public function storeModule(Request $request, $subjectId)
    {
        $subject = $this->ensureAssignedSubject($subjectId);

        $request->validate([
            'module_no' => 'required|integer',
            'title' => 'required|string|max:200',
        ]);

        SubjectModule::create([
            'subject_id' => $subject->id,
            'module_no' => $request->module_no,
            'title' => $request->title,
        ]);

        return back()->with('success', 'Module added successfully');
    }

    /**
     * 📌 STORE SUB MODULE
     */
    public function storeSubModule(Request $request, $moduleId)
    {
        $module = SubjectModule::findOrFail($moduleId);

        // 🔒 Ensure module belongs to employee's subject
        $this->ensureAssignedSubject($module->subject_id);

        $request->validate([
            'sub_module_no' => 'required|string|max:10',
            'title' => 'required|string|max:200',
        ]);

        SubjectSubModule::create([
            'subject_module_id' => $module->id,
            'sub_module_no' => $request->sub_module_no,
            'title' => $request->title,
        ]);

        return back()->with('success', 'Sub Module added successfully');
    }
}