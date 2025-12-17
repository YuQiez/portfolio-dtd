<?php

namespace App\Http\Controllers;

use App\Models\Education;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $educations = Education::all();
        return view("Admin.education", compact('educations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'date' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'description' => 'required|string',

        ]);

        try {
            Education::create([
                'date' => $request->date,
                'name' => $request->name,
                'description' => $request->description,

            ]);
            return redirect()->route('education.index')->with('success', 'Education added successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while adding education: ' . $e->getMessage());
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(Education $education)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Education $education)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Education $education)
    {
        $this->validate($request, [
            'date' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'description' => 'required|string',

        ]);
        try {
            Education::findOrFail($education->id)->update([
                'date' => $request->date,
                'name' => $request->name,
                'description' => $request->description,

            ]);
            return redirect()->route('education.index')->with('success', 'Education updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while updating education: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Education $education)
    {
        $education->delete();
        return redirect()->route('education.index')->with('success', 'Education deleted successfully.');
    }
}
