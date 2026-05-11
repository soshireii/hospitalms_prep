<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Patient') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <a href="{{ route('patient.index') }}" class="text-right text-gray-600 underline">Back</a>
                    <form action="{{ route('patient.update', $patient->id) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label>Firstname:</label>
                            <input type="text" name="fname" class="w-full px-2 rounded-md" value="{{$patient->fname}}" required>
                        </div>
                        <div class="mb-4">
                            <label>Lastname:</label>
                            <input type="text" name="lname" class="w-full px-2 rounded-md" value="{{$patient->lname}}" required>
                        </div>
                        <div class="mb-4">
                            <label>Contact:</label>
                            <input type="text" name="contact" class="w-full px-2 rounded-md" value="{{$patient->contact}}" required>
                        </div>
                        <div class="mb-4">
                            <label>Email:</label>
                            <input type="email" name="email" class="w-full px-2 rounded-md" value="{{$patient->email}}" required>
                        </div>
                        <button type="submit" class="px-6 py-2 bg-blue-500 text-white hover:bg-blue-300 rounded-md">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>