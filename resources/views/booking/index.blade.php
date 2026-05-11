<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Booking') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{route('booking.index')}}" method="get">
                        <input type="text" name="search" class="px-2 w-full rounded-md mb-4" placeholder="search for booking...">
                        <button type="submit" class="bg-blue-400 text-white px-2 py-1 rounded-md mb-4">Search</button>
                    </form>
                    <a href="{{route('booking.create')}}" class="bg-green-400 text-white px-2 py-1 rounded-md mb-4">Add booking</a>
                    <table class="w-full border-none mt-4">
                        <thead class="bg-gray-300 py-2">
                            <tr>
                                <th class="px-6 py-4 text-center text-xs text-gray-600">Patient Name</th>
                                <th class="px-6 py-4 text-center text-xs text-gray-600">Doctor Name</th>
                                <th class="px-6 py-4 text-center text-xs text-gray-600">Date</th>
                                <th class="px-6 py-4 text-center text-xs text-gray-600">Status</th>
                                <th class="px-6 py-4 text-center text-xs text-gray-600">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            @forelse ($bookings as $booking)
                            <tr>
                                <td class="text-center text-xs text-gray-500">{{$booking->patient->fname}} {{$booking->patient->lname}}</td>
                                <td class="text-center text-xs text-gray-500">{{$booking->doctor->fname}} {{$booking->doctor->lname}}</td>
                                <td class="text-center text-xs text-gray-500">{{$booking->booking_date}}</td>
                                <td class="text-center text-xs text-gray-500 uppercase">{{$booking->status}}</td>
                                <td>
                                    <a href="{{ route('booking.edit', $booking->id) }}" class="px-6 py-2 bg-green-500 text-white hover:bg-green-300 rounded-md">Edit</a>
                                    <form action="{{ route('booking.delete', $booking->id) }}" method="post" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-6 py-1.5 bg-red-500 text-white hover:bg-red-300 rounded-md" onclick="return confirm('Are you sure you want to delete this booking?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap" colspan="5">No booking found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>