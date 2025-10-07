<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use Illuminate\Http\Request;

class FacultyController extends Controller
{
   
    public function index()
    {
        return response()->json(Faculty::all());
    }

  
    public function store(Request $request)
    {
        $validated = $request->validate([
            'slug' => 'required|string|unique:faculties,slug',
            'name' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'credentials' => 'nullable|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string',
            'image' => 'nullable|image|max:2048',

            
            'education' => 'nullable|json',
            'courses' => 'nullable|json',
            'publications' => 'nullable|json',
            'research' => 'nullable|json',
            'officeHours' => 'nullable|json',
        ]);

        foreach (['education', 'courses', 'publications', 'research', 'officeHours'] as $jsonField) {
            if ($request->has($jsonField)) {
                $decoded = json_decode($request->input($jsonField), true);
                if ($jsonField === 'officeHours') {
                    $validated['office_hours'] = $decoded; // match DB column
                } else {
                    $validated[$jsonField] = $decoded;
                }
            }
        }

       
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images/faculty', 'public');
            $validated['image'] = "/storage/" . $path;
        }

        $faculty = Faculty::create($validated);
        return response()->json($faculty, 201);
    }

    
    public function update(Request $request, $id)
{
    $faculty = Faculty::findOrFail($id);

    
    $rules = [
        'slug' => 'sometimes|string|unique:faculties,slug,' . $faculty->id,
        'name' => 'sometimes|string|max:255',
        'title' => 'nullable|string|max:255',
        'credentials' => 'nullable|string',
        'email' => 'nullable|email',
        'phone' => 'nullable|string|max:20',
        'bio' => 'nullable|string',
        
    ];

    if ($request->hasFile('image')) {
        $rules['image'] = 'image|max:2048';
    }

    //
    $validated = $request->validate($rules);

  
    foreach (['education', 'courses', 'publications', 'research', 'officeHours'] as $jsonField) {
        if ($request->has($jsonField)) {
            $decoded = json_decode($request->input($jsonField), true);
            if ($jsonField === 'officeHours') {
                $validated['office_hours'] = $decoded;
            } else {
                $validated[$jsonField] = $decoded;
            }
        }
    }

   
    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('images/faculty', 'public');
        $validated['image'] = "/storage/" . $path;
    }

    $faculty->update($validated);
    return response()->json($faculty);
}


    
    public function destroy($id)
    {
        $faculty = Faculty::findOrFail($id);
        $faculty->delete();

        return response()->json(['message' => 'Faculty deleted successfully']);
    }
}
