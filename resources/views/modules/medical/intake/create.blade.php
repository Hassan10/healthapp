<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('New Patient Intake') }}
        </h2>
    </x-slot>

    <div class="p-6">
        <form method="POST" action="{{ route('medical.intake.store') }}">
            @csrf
            <div class="mb-4">
                <label class="block font-semibold">Name</label>
                <input type="text" name="name" class="border rounded w-full p-2" required>
            </div>
            <div class="mb-4">
                <label class="block font-semibold">Age</label>
                <input type="number" name="age" class="border rounded w-full p-2" required>
            </div>
            <div class="mb-4">
                <label class="block font-semibold">Gender</label>
                <select name="gender" class="border rounded w-full p-2" required>
                    <option>Male</option>
                    <option>Female</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="block font-semibold">Diagnosis</label>
                <input type="text" name="diagnosis" class="border rounded w-full p-2">
            </div>
            <div class="mb-4">
                <label class="block font-semibold">Hospital</label>
                <input type="text" name="hospital" class="border rounded w-full p-2">
            </div>
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Save</button>
        </form>
    </div>
</x-app-layout>
