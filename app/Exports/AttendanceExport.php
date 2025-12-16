<?php

namespace App\Exports;

use App\Models\EmployeeAttendance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class AttendanceExport implements FromView
{
    protected $date;
    protected $departmentId;

    public function __construct($date, $departmentId = null)
    {
        $this->date = $date;
        $this->departmentId = $departmentId;
    }

    public function view(): View
    {
        $query = EmployeeAttendance::with('employee.department')
            ->whereDate('date', $this->date);

        if ($this->departmentId) {
            $query->whereHas('employee', function ($q) {
                $q->where('department_id', $this->departmentId);
            });
        }

        $attendances = $query->get();

        // Group by department title
        $groupedAttendances = $attendances->groupBy(function ($a) {
            return $a->employee->department->title ?? 'N/A';
        });

        return view('admin.exports.attendance_excel', [
            'date' => $this->date,
            'groupedAttendances' => $groupedAttendances,
        ]);
    }
}

