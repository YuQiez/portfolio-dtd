<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use Illuminate\Http\Request;

class ExperienceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $experiences = Experience::all();
        return view("Admin.experience", compact('experiences'));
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
            'company' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'required|string',

        ]);

        try {
            Experience::create([
                'date' => $request->date,
                'company' => $request->company,
                'location' => $request->location,
                'title' => $request->title,
                'description' => $request->description,

            ]);
            return redirect()->route('experience.index')->with('success', 'Experience added successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while adding experience: ' . $e->getMessage());
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(Experience $experience)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Experience $experience)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Experience $experience)
    {
        $this->validate($request, [
            'date' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'required|string',

        ]);
        try {
            Experience::findOrFail($experience->id)->update([
                'date' => $request->date,
                'company' => $request->company,
                'location' => $request->location,
                'title' => $request->title,
                'description' => $request->description,

            ]);
            return redirect()->route('experience.index')->with('success', 'Experience updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while updating experience: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Experience $experience)
    {
        $experience->delete();
        return redirect()->route('experience.index')->with('success', 'Experience deleted successfully.');
    }
}
