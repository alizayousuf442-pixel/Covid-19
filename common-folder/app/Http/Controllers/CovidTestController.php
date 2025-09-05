<?php

namespace App\Http\Controllers;

use App\Models\CovidTest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CovidTestController extends Controller
{
    // USER SIDE
    public function create()
    {
        return view('user.covid'); 
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fname'       => 'required|string|max:255',
            'cnic'        => 'required|string|max:20',
            'phone'       => 'required|string|max:20',
            'email'       => 'required|email',
            'address'     => 'required|string',
            'test_date'   => 'required|date',
            'symptoms'    => 'nullable|array',
            'hospital'    => 'required|string',
            'cnic_image'  => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->has('symptoms')) {
            $validated['symptoms'] = json_encode($request->symptoms);
        }

        if ($request->hasFile('cnic_image')) {
            $imageName = time() . '.' . $request->cnic_image->extension();
            $request->cnic_image->move(public_path('uploads/cnic_images'), $imageName);
            $validated['cnic_image'] = 'uploads/cnic_images/' . $imageName;
        }

        $validated['user_id'] = Auth::id();

        CovidTest::create($validated);

        return redirect()->route('covidtests.create')->with('success', 'COVID-19 Test Registered Successfully!');
    }

    // ADMIN SIDE
    public function index()
    {
        $tests = CovidTest::with('user')->latest()->get();
        return view('hospital.covid.index', compact('tests'));
    }

    public function edit(CovidTest $covidtest)
    {
        return view('hospital.covid.edit', compact('covidtest'));
    }

    public function update(Request $request, CovidTest $covidtest)
    {
        $validated = $request->validate([
            'status' => 'required|in:Pending,Approved,Rejected'
        ]);

        $covidtest->update($validated);

        return redirect()->route('covidtests.index')->with('success', 'Test deleted successfully!');

    }

    public function destroy(CovidTest $covidtest)
    {
        $covidtest->delete();

        return redirect()->route('hospital.covid.index')->with('success', 'Test deleted successfully!');
    }
}
