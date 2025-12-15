<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
       
        if(Auth::check())
        {
         
            if(Auth::user()->userType == 'admin')
            {
                
                return redirect('admin/');
            }           
            elseif(Auth::user()->userType == 'employee')
            {           
                return redirect('employee/');
            }
            elseif(Auth::user()->userType == 'applicant')
            {
                return redirect('applicant');
            }
        }
        else
        {
        
            return redirect('/login');
         

        }
    }
}
