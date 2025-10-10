<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use App\Models\User;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $leave = Leave::all();
        return view('leave.view', compact('leave'));
       
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('leave.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       
            $request->validate(
                [
                    'leave_type'  => 'required',
                    'description' => 'required',
                ],
                [
                    'leave_type.required' => 'leave_type is required',
                    'description.required' => 'Short Name is required',
                ]
            );
         
            $leave = Leave::create([
                'leave_type'  => $request->input('leave_type'),
                'description' => $request->input('description'),
            ]);
            return redirect()->route('leave.view')->with('success', 'Leave created successfully');
        
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $leave=Leave::all();
        return view('leave.view',compact('leave'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $leave=Leave::find($id);
        return view('leave.edit',compact('leave'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       
        $leave = Leave::find($id);
        $leave->update([
            'leave_type'  => $request->input('leave_type'),
            'description' => $request->input('description'),
        ]);

        return redirect()->route('leave.view')->with('success', ' updated successfully!');
    }

    /**
     * 
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Leave::find($id)->delete();
        $leave = Leave::all();
        return view('leave.view', compact('leave'));
    }
}

