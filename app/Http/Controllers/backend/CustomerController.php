<?php

namespace App\Http\Controllers\backend;

use App\Models\Customer;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CustomerController extends Controller
{
    function index(){
        $customers = Customer::latest()->paginate(15);
        return view('backend.customer.index',compact('customers'));
    }


    function destroy($id){
       $customer = Customer::findOrFail($id);
       $customer->delete();
       return back();
    }
}
