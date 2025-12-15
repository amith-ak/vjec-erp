<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;


class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
    public function loginOld(Request $request)
    {
        // Check validation - Note : you can change validation as per your requirements 
        // $this->validate($request, [
        //     'mobile_no' => 'required|regex:/[0-9]{10}/|digits:10',   
                      
        // ]);
       
        if(is_numeric($request->get('email')))
        {
            $mobile_no = $request->get('email');
           
            if(User::where('phone', $mobile_no)->exists())
            {
             $user = User::where('phone', $mobile_no)->first();
             if($request->get('email') != $user->phone1) {
                 \session()::put('errors', 'Please login using your registered phone or email!!');
                 return back();
             }   
            }
           
        }
        else
        {
            if(User::where('email', $request->get('email'))->exists())
            {
             $user = User::where('email', $request->get('email'))->first();
             if($request->get('email') != $user->email) {
                 \session()::put('errors', 'Please check you credentials');
                 return back();
             }   
            }
            elseif(User::where('userName', $request->get('email'))->exists())
            {
             $user = User::where('userName', $request->get('email'))->first();
          
                if($request->get('email') != $user->userName )
                {
                    toast('Invalid Credentials!','warning');
                
                    return back();
                }  
                
            }
            else
            {
                // Alert::warning('Error','Invalid credentials');
                return back();
            }

        }
        Auth::login($user);
        
        // Redirect home page
        return redirect()->route('home');
    }
    public function login(Request $request)
    {
        // Check validation - Note : you can change validation as per your requirements 
        // $this->validate($request, [
        //     'mobile_no' => 'required|regex:/[0-9]{10}/|digits:10',   
                      
        // ]);
        
       
        if(is_numeric($request->get('email')))
        {
            $mobile_no = $request->get('email');
           
            if(User::where('phone', $mobile_no)->exists())
            {
             $user = User::where('phone', $mobile_no)->first();
             if($request->get('email') != $user->phone) 
             {
                 \session()::put('errors', 'Please login using your registered phone or email!!');
                 return back();
             }   
            }
           
        }
        else
        {
           
            if(User::where('email', $request->get('email'))->exists())
            {
                
             $user = User::where('email', $request->get('email'))->first();
             if($request->get('email') != $user->email)
             {
                 //dd('hercvde');
                //  \session()::put('errors', 'Please login using your registered phone or email!!');
                 Alert::warning('Alert','Please check your phone or email!!');
                 return back();
             }   
            }
            elseif(User::where('userName', $request->get('email'))->exists())
            {
             $user = User::where('userName', $request->get('email'))->first();
          
             if($request->get('email') != $user->userName) {
                // \session()::put('errors', 'Please login with your registration number.!!');
                 Alert::warning('Alert','Please check your Credentials.!!');
                 return back();
             }   
            }
            else
            {
                Alert::warning('Error','Invalid credentials');
                return back();
            }

        }
     
        Auth::login($user);
        
        // Redirect home page
        return redirect()->route('home');
    }
}
