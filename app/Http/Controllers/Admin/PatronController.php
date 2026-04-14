<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patron;
use Illuminate\Http\Request;

class PatronController extends Controller
{
    public function index()
    {
        $patrons = Patron::latest()->paginate(10);
        return view('admin.patrons.index', compact('patrons'));
    }

    public function create()
    {
        return view('admin.patrons.create');
    }
public function show($id)
{
    $patron = \App\Models\Patron::findOrFail($id);
    return view('admin.patrons.show', compact('patron'));
}
public function store(Request $request)
{
    $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name'  => 'required|string|max:255',
        'email'      => 'required|email|unique:patrons,email',
        'phone'      => 'nullable|string|max:20',
        'address'    => 'nullable|string|max:255',
        'grade'      => 'nullable|string|max:10',   // dagdag
        'section'    => 'nullable|string|max:50',   // dagdag
    ]);

    Patron::create([
        'first_name' => $request->first_name,
        'last_name'  => $request->last_name,
        'email'      => $request->email,
        'phone'      => $request->phone,
        'address'    => $request->address,
        'grade'      => $request->grade,
        'section'    => $request->section,
    ]);

    return redirect()->route('admin.patrons.index')->with('success', 'Patron added successfully!');
}
    public function edit(Patron $patron)
    {
        return view('admin.patrons.edit', compact('patron'));
    }

   public function update(Request $request, Patron $patron)
{
    $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name' => 'required|string|max:255',
        'email' => 'required|email|unique:patrons,email,' . $patron->id,
        'phone' => 'nullable|string|max:20',
        'address' => 'nullable|string|max:255',
        'grade' => 'nullable|string|max:10',
        'section' => 'nullable|string|max:50',
    ]);

    $patron->update($request->all());

    return redirect()
        ->route('admin.patrons.index')
        ->with('success', 'Patron updated successfully!');
}

    public function destroy(Patron $patron)
    {
        $patron->delete();
        return redirect()->route('admin.patrons.index')->with('success', 'Patron deleted successfully!');
    }
}