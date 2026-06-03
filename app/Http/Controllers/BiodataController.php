<?php

namespace App\Http\Controllers;

use App\Models\Biodata;
use Illuminate\Http\Request;

class BiodataController extends Controller
{
    public function index()
    {
        $biodata = Biodata::first();
        
        $education = [
            [
                'year' => '2011-2017',
                'school' => 'Labit East Elementary School',
                'course' => null
            ],
            [
                'year' => '2017-2023',
                'school' => 'Urdaneta City National High School',
                'course' => null
            ],
            [
                'year' => '2023-Present',
                'school' => 'Pangasinan State University',
                'course' => 'Bachelor of Science in Information Technology'
            ]
        ];

        $skills = ['Flutter', 'Java', 'HTML'];

        return view('biodata.index', compact('biodata', 'education', 'skills'));
    }

    public function show($id)
    {
        $biodata = Biodata::findOrFail($id);
        return view('biodata.show', compact('biodata'));
    }

    public function create()
    {
        return view('biodata.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'program' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email',
            'address' => 'required|string',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:Male,Female,Other',
            'nationality' => 'required|string|max:255',
            'about' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle photo upload to public folder
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/photos'), $filename);
            $validated['photo_path'] = 'images/photos/' . $filename;
        }

        // Remove the photo key since we're using photo_path
        unset($validated['photo']);

        Biodata::create($validated);

        return redirect()->route('biodata.index')->with('success', 'Biodata created successfully!');
    }
}
