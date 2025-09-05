<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VaccineRegister;

class VaccineRegisterController extends Controller
{
    // Show all vaccine registrations
    public function index()
    {
        $vaccines = VaccineRegister::latest()->get();
        return view('hospital.vaccine.index', compact('vaccines'));
    }

    // Show create form
    public function create()
    {
        return view('user.vaccine');
    }

    // Store vaccine registration
    public function store(Request $request)
    {
        $validated = $request->validate([
            'fname'        => 'required|string|max:255',
            'lname'        => 'required|string|max:255',
            'cnic'         => 'required|string',
            'age'          => 'required|integer',
            'location'     => 'required|string|max:255',
            'vaccine_name' => 'required|string', // changed here
            'date'         => 'required|date',
            'cnic_image'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $validated['user_id'] = auth()->id();

        // File upload
        if ($request->hasFile('cnic_image')) {
            $imageName = time().'_'.$request->cnic_image->getClientOriginalName();
            $request->cnic_image->move(public_path('uploads/cnic'), $imageName);
            $validated['cnic_image'] = 'uploads/cnic/'.$imageName;
        }

        VaccineRegister::create($validated);

        return redirect()->route('hospital.vaccine.index')->with('success', 'Vaccine registration created successfully!');
    }

    // Edit form
    public function edit(VaccineRegister $vaccine)
    {
        return view('hospital.vaccine.edit', compact('vaccine'));
    }

    // Update vaccine details
    public function update(Request $request, VaccineRegister $vaccine)
    {
        $validated = $request->validate([
            'fname'        => 'required|string|max:255',
            'lname'        => 'required|string|max:255',
            'cnic'         => 'required|string',
            'age'          => 'required|integer',
            'location'     => 'required|string|max:255',
            'vaccine_name' => 'required|string', // changed here
            'date'         => 'required|date',
            'cnic_image'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('cnic_image')) {
            $imageName = time().'_'.$request->cnic_image->getClientOriginalName();
            $request->cnic_image->move(public_path('uploads/cnic'), $imageName);
            $validated['cnic_image'] = 'uploads/cnic/'.$imageName;
        }

        $vaccine->update($validated);

        return redirect()->route('hospital.vaccine.index')->with('success', 'Vaccine details updated successfully!');
    }

    // Delete
    public function destroy(VaccineRegister $vaccine)
    {
        $vaccine->delete();
        return redirect()->route('hospital.vaccine.index')->with('success', 'Vaccine record deleted successfully!');
    }
}
