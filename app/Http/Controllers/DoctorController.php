<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{

    public function index(Request $request)
    {
        $search = $request->search;
        $doctors = Doctor::when($search, function($query) use ($search){
            $query->where('fname','like',"%{$search}%")
            ->orWhere('lname','like',"%{$search}%")
            ->orWhere('contact','like',"%{$search}%")
            ->orWhere('email','like',"%{$search}%")
            ->orWhere('role','like',"%{$search}%");
        })->get();
        return view('doctor.index', compact('doctors'));
    }

    public function create()
    {
        return view('doctor.create');
    }

    public function store(Request $request)
    {
        Doctor::create([
            'fname' => $request->fname,
            'lname' => $request->lname,
            'contact' => $request->contact,
            'email' => $request->email,
            'role' => $request->role,
        ]);
        return redirect()->route('doctor.index')->with('success','Doctor added successfully.');
    }

    public function show(Doctor $doctor)
    {
        //
    }

    public function edit($id)
    {
        $doctor = Doctor::findOrFail($id);
        return view('doctor.edit', compact('doctor'));
    }

    public function update(Request $request, $id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->update([
            'fname' => $request->fname,
            'lname' => $request->lname,
            'contact' => $request->contact,
            'email' => $request->email,
            'role' => $request->role,
        ]);
        return redirect()->route('doctor.index')->with('success','Doctor updated successfully.');
    }

    public function destroy($id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->delete();
        return redirect()->route('doctor.index')->with('success','Doctor deleted successfully.');
    }
}
