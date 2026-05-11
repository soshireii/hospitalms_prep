<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add Doctor') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <a href="{{route('doctor.index')}}" class="underline text-gray-600 text-right">Back</a>
                    <form action=" {{ route('doctor.store') }}" method="post">
                        @csrf
                        <div class="mb-4 mt-4">
                            <label>Firstname:</label>
                            <input type="text" name="fname" class="w-full px-2 rounded-md" required>
                        </div>
                        <div class="mb-4">
                            <label>Lastname:</label>
                            <input type="text" name="lname" class="w-full px-2 rounded-md" required>
                        </div>
                        <div class="mb-4">
                            <label>Contact:</label>
                            <input type="text" name="contact" class="w-full px-2 rounded-md" required>
                        </div>
                        <div class="mb-4">
                            <label>Email:</label>
                            <input type="email" name="email" class="w-full px-2 rounded-md" required>
                        </div>
                        <div class="mb-4">
                            <label>Role:</label>
                            <select class="w-full px-2 rounded-md" name="role" required>
                                <option value="Cardiologist">Cardiologist</option>
                                <option value="Dermatologist">Dermatologist</option>
                                <option value="Psychiatrist">Psychiatrist</option>
                                <option value="Neurologist">Neurologist</option>
                            </select>
                        </div>
                        <button type="submit" class="px-6 py-2 bg-blue-500 text-white hover:bg-blue-300 rounded-md">Add</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>