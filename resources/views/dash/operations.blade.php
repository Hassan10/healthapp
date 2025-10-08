<x-app-layout>
    <h1>Operations Agent Dashboard</h1>
    <p>Patient intake, hospital coordination, and travel support.</p>
    <div class="p-6">
    <a href="{{ route('medical.intake.index') }}" class="block text-blue-600 hover:underline">
        → Patient Intake
    </a>
    <a href="#" class="block text-blue-600 hover:underline">
        → Hospital Coordination
    </a>
    <a href="#" class="block text-blue-600 hover:underline">
        → Travel
    </a>
</div>
</x-app-layout>

