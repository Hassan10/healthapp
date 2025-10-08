<?php

namespace App\Http\Controllers\Medical;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Patient;

class PatientIntakeController extends Controller
{
    public function index()
    {
        $patients = Patient::latest()->get();
        return view('modules.medical.intake.index', compact('patients'));
    }

    public function create()
    {
        return view('modules.medical.intake.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'age' => 'required|integer',
            'gender' => 'required|string',
            'diagnosis' => 'nullable|string',
            'hospital' => 'nullable|string',
        ]);

        Patient::create($data);

        return redirect()->route('medical.intake.index')->with('success', 'Patient added successfully.');
    }
}
