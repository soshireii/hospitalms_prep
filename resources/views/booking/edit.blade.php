<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Booking') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <a href="{{ route('booking.index') }}" class="text-right text-gray-600 underline">Back</a>
                    <form action="{{ route('booking.update', $booking->id) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="mb-4 mt-4">
                            <label>Patient:</label>
                            <select name="patient_id" class="w-full px-2 rounded-md" required>
                                @foreach ($patients as $patient)
                                <option value="{{$patient->id}}" {{ $booking->patient_id == $patient->id ? 'selected' : '' }}>#{{$patient->id}} {{$patient->fname}} {{$patient->lname}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label>Doctor:</label>
                            <select name="doctor_id" class="w-full px-2 rounded-md" required>
                                @foreach ($doctors as $doctor)
                                <option value="{{$doctor->id}}" {{ $booking->doctor_id == $doctor->id ? 'selected' : '' }}>#{{$doctor->id}} {{$doctor->fname}} {{$doctor->lname}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label>Booking Date:</label>
                            <input type="date" name="booking_date" class="w-full px-2 rounded-md" value="{{ $booking->booking_date }}" required>
                        </div>
                        <div class="mb-4">
                            <label>Status:</label>
                            <select name="status" class="w-full px-2 rounded-md" required>
                                <option value="pending" {{$booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="completed" {{$booking->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{$booking->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <button type="submit" class="px-6 py-2 bg-blue-500 text-white hover:bg-blue-300 rounded-md">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>