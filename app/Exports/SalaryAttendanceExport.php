<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class SalaryAttendanceExport implements FromView
{
    protected $attendances;
    protected $from;
    protected $to;

    public function __construct($attendances, $from, $to)
    {
        $this->attendances = $attendances;
        $this->from = $from;
        $this->to = $to;
    }

    public function view(): View
    {
        return view('admin.salary-attendance.excel', [
            'attendances' => $this->attendances,
            'from' => $this->from,
            'to' => $this->to
        ]);
    }
}

