<?php

namespace App\Http\Controllers;


use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $services = Service::all();
        return view('Admin.services', compact('services'));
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
            'icon' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'description' => 'required|string'

        ]);

        try {
            Service::create([
                'icon' => $request->icon,
                'name' => $request->name,
                'description' => $request->description,

            ]);
            return redirect()->route('service.index')->with('success', 'Service added successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while adding ser: ' . $e->getMessage());
        }
    }



    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $service)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Service $service)
    {
        $this->validate($request, [
            'icon' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'description' => 'required|string'

        ]);
        try {
            $service->update([
                'icon' => $request->icon,
                'name' => $request->name,
                'description' => $request->description,

            ]);
            return redirect()->route('service.index')->with('success', 'Service updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred while updating service: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('services.index')->with('success', 'Service deleted successfully.');
    }
}
