<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{

    public function index(Request $request)
    {
        $search = $request->search;
        $patients = Patient::when($search, function ($query) use ($search) {
            $query->where('fname', 'like', "%{$search}%")
                ->orWhere('lname', 'like', "%{$search}%")
                ->orWhere('contact', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
        })->get();
        return view('patient.index', compact('patients'));
    }

    public function create()
    {
        return view('patient.create');
    }

    public function store(Request $request)
    {
        Patient::create([
            'fname' => $request->fname,
            'lname' => $request->lname,
            'contact' => $request->contact,
            'email' => $request->email,
        ]);
        return redirect()->route('patient.index')->with('success', 'Patient added successfully.');
    }

    public function show(Patient $patient)
    {
        //
    }

    public function edit($id)
    {
        $patient = Patient::findOrFail($id);
        return view('patient.edit', compact('patient'));
    }

    public function update(Request $request, $id)
    {
        $patient = Patient::findOrFail($id);
        $patient->update([
            'fname' => $request->fname,
            'lname' => $request->lname,
            'contact' => $request->contact,
            'email' => $request->email,
        ]);
        return redirect()->route('patient.index')->with('success', 'Patient updated successfully.');
    }

    public function destroy($id)
    {
        $patient = Patient::findOrFail($id);
        $patient->delete();
        return redirect()->route('patient.index')->with('success', 'Patient successfully deleted.');
    }
}
