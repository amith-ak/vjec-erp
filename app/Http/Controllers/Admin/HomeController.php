<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
  public function index()
  {    
    return view('admin.dashboard');
  }
  public function configuration()
  {
    return view('admin.configuration');
  }
  public function testFun()
  {
    return view('admin.dashboard');
  }
}
