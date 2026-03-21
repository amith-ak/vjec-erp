<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseOutcome;
use Illuminate\Http\Request;
class CourseOutcomeController extends Controller
{
    public function index(){
        $course_outcomes = CourseOutcome::all();
        return view('admin.courseOutcomes',compact('course_outcomes'));
    }
    

}