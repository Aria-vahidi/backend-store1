<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patients;

class PatientsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients=Patients::all();
        return view('patients.index',compact('patients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('patients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $validated = $request->validate([
        'first_name' => 'required|string|max:100',
        'last_name' => 'required|string|max:100',
        'national_code' => 'required|digits:10',
        'date_of_birth' => 'required|date',
        'gender' => 'required|in:male,female',
        'insurance_type' => 'required|string|max:100',
        'medical_history' => 'nullable|string',
    ]);

    Patients::create($validated);

    return back()->with('success', 'اطلاعات بیمار با موفقیت ثبت شد.');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Patients $patients)
    {
        return view('patients.edit',compact('patients'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Patients $patients)
    {
        $patients->update($request->all());
        return redirect(route('admin.patients.index'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Patients $patients)
    {
        $patients->delete();
        return redirect(route('admin.patients.index'));
    }
}
