<?php

namespace App\Http\Controllers;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{

    public function index(Request $request)
    {
        $search = $request->search;
        $bookings = Booking::with(['patient', 'doctor'])->when($search, function($query) use ($search) {
            $query->whereHas('patient', function($q) use ($search) {
                $q->where('fname', 'like', "%{$search}%")
                ->orWhere('lname', 'like', "%{$search}%");        
            })->orWhereHas('doctor', function($q) use ($search) {
                $q->where('fname', 'like', "%{$search}%")
                ->orWhere('lname', 'like', "%{$search}%");
            })->orWhere('status', 'like', "%{$search}%");
        })->get();

        return view('booking.index', compact('bookings', 'search'));
    }

    public function create()
    {
        $patients = Patient::all();
        $doctors = Doctor::all();
        return view('booking.create', compact('patients', 'doctors'));
    }

    public function store(Request $request)
    {
        Booking::create([
            'patient_id' => $request->patient_id,
            'doctor_id' => $request->doctor_id,
            'booking_date' => $request->booking_date,
            'status' => $request->status,
        ]);
        return redirect()->route('booking.index')->with('success', 'Booking added successfully.');
    }

    public function show(Booking $booking)
    {
        //
    }

    public function edit($id)
    {
        $booking = Booking::findOrFail($id);
        $patients = Patient::all();
        $doctors = Doctor::all();
        return view('booking.create', compact('booking', 'patients', 'doctors'));
    }

    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        $booking->update([
            'patient_id' => $request->patient_id,
            'doctor_id' => $request->doctor_id,
            'booking_date' => $request->booking_date,
            'status' => $request->status,
        ]);
        return redirect()->route('booking.index')->with('success', 'Booking updated successfully.');
    }

    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();
        return redirect()->route('booking.index')->with('success', 'Booking deleted successfully.');
    }
}
