<?php

namespace App\Http\Controllers\frontend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
      use AuthenticatesUsers;

       protected $redirectTo = '/my-profile';

        protected function guard()
    {
        return Auth::guard('customer');
    }
        public function showLoginForm()
    {
        return view('auth.signin');
    }
}
