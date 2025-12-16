<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Holiday;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class HolidayGenerationController extends Controller
{
    public function index()
    {
        return view('admin.holidays.generate');
    }

    public function store(Request $request)
    {
        $request->validate([
            'year' => 'required|digits:4|integer|min:2000|max:2200'
        ]);

        $year = $request->year;

        DB::beginTransaction();
        try {
            $startDate = Carbon::createFromDate($year, 1, 1);
            $endDate = Carbon::createFromDate($year, 12, 31);

            $date = $startDate->copy();
            $insertData = [];

            while ($date->lte($endDate)) {
                $dayOfWeek = $date->dayOfWeek; // 0 = Sunday, 6 = Saturday

                if ($dayOfWeek === Carbon::SUNDAY) {
                    $insertData[] = [
                        'title' => 'Sunday',
                        'start_date' => $date->copy(),
                        'end_date' => $date->copy(),
                        'recurring' => 1,
                        'type' => 'Weekly Off',
                        'status' => 1,
                        'month' => $date->format('F'),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                if ($dayOfWeek === Carbon::SATURDAY) {
                    $weekOfMonth = ceil($date->day / 7);

                    if (in_array($weekOfMonth, [2, 4])) {
                        $insertData[] = [
                            'title' => "{$weekOfMonth} Saturday",
                            'start_date' => $date->copy(),
                            'end_date' => $date->copy(),
                            'recurring' => 1,
                            'type' => 'Weekly Off',
                            'status' => 1,
                            'month' => $date->format('F'),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                }

                $date->addDay();
            }

            Holiday::insert($insertData);

            DB::commit();
            return redirect()->back()->with('success', "Holidays for $year generated successfully.");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error occurred: ' . $e->getMessage());
        }
    }
}
