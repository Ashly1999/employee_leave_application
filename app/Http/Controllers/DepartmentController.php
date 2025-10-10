<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        return view('department.create');
    }

   


    public function store(Request $request)
     {

        if (auth()->user()->role == 1)
        {
            $request->validate([
                'dept_name'  => 'required|unique:departments,dept_name',
                'short_name' => 'required',
            ], 
            [
                'dept_name.required' => 'Department Name is required',
                'dept_name.unique'   => 'Department Name already exists',
                'short_name.required' =>'Short Name is required',
            ]);
            $dep = Department::create([
                'dept_name'  => $request->input('dept_name'),
                'short_name' => $request->input('short_name'),
            ]);
            return redirect()->route('new')->with('success','Department created successfully');
        }
        else
        {
            return view('department.view');
        }

    }

    public function show(Request $request)
    {
        $dep=Department::all();
        $search = $request->input('search');
        $dep = Department::when($search, function ($query, $search) {
          
            return $query->where('dept_name', 'like', "%{$search}%")
                ->orWhere('short_name', 'like', "%{$search}%");
        })->get();
        return view('department.view',compact('dep','search'));
    }

    public function edit($id)
    {
        $dep = Department::findOrFail($id);
        return view('department.edit',compact('dep'));
    }

    public function update($id,Request $request)
    {

        $request->validate([
            'dept_name' => 'required|string|max:255',
            'short_name' => 'required|string|max:50',
        ]);

        $department = Department::findOrFail($id);

        $department->update([
            'dept_name' => $request->dept_name,
            'short_name' => $request->short_name,
        ]);

        return redirect()->route('department.view')->with('success', 'Department updated successfully!');
    }

    public function destroy($id)
    {
        $dep=Department::find($id);
        $dep->delete();
        return redirect()->route('department.view')->with('success', 'Department deleted successfully!');
    }

    }


