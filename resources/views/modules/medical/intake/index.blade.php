<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Patient Intake') }}
        </h2>
    </x-slot>

    <div class="p-6">
        <a href="{{ route('medical.intake.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">New Patient</a>

        <table class="min-w-full mt-4 bg-white shadow rounded">
            <thead>
                <tr>
                    <th class="p-2 text-left">Name</th>
                    <th class="p-2 text-left">Age</th>
                    <th class="p-2 text-left">Gender</th>
                    <th class="p-2 text-left">Diagnosis</th>
                    <th class="p-2 text-left">Hospital</th>
                </tr>
            </thead>
            <tbody>
                @foreach($patients as $patient)
                    <tr class="border-t">
                        <td class="p-2">{{ $patient->name }}</td>
                        <td class="p-2">{{ $patient->age }}</td>
                        <td class="p-2">{{ $patient->gender }}</td>
                        <td class="p-2">{{ $patient->diagnosis }}</td>
                        <td class="p-2">{{ $patient->hospital }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>
