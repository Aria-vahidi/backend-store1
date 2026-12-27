<?php

namespace App\Http\Controllers;

use App\Models\Patients;

class AdminPatientsController extends Controller
{
    public function index()
    {
        $patients = Patients::latest()->get();

        return view('admin.patients.index', compact('patients'));
    }
}