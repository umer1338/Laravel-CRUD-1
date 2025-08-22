<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\employees; // Assuming you have an Employee model

class employeeController extends Controller
{
    //
    public function index()
    {
        return view('employee');
    }

    public function create(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:15',
            'designation' => 'required|string|max:100',
            'joining_date' => 'required|date',
        ]);

        $employee = new employees();
        $employee->name = $request['name'];
        $employee->email = $request['email'];
        $employee->phone = $request['phone'];
        $employee->designation = $request['designation'];
        $employee->joining_date = $request['joining_date'];
        
        $employee->save();
    }

    public function showData(){
        $employees = employees::all();
        // echo "<pre>";
        // print_r($employees->toArray());
        $data = compact('employees');
        return view('employee-list')->with($data);
    }

    public function destroy($id){
        $employee = employees::find($id);
        $employee->delete();
        return redirect()->back();
    }
}
