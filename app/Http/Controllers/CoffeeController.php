<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\coffeeShop;

class CoffeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Back to form
        $coffees  = coffeeShop::all();
        return view('index', compact('coffees'));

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
        $validated = $request->validate([
            'img' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'size' => 'required|string|max:50',
        ]);

        if ($request->hasFile('img')) {
            $file = $request->file('img');
            $filename = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            $validated['img'] = 'uploads/'.$filename;
        }

        CoffeeShop::create($validated);

        return redirect()->back()->with('message', 'Coffee added successfully!');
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'img' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'size' => 'required|string|max:50',
        ]);

        $coffees = CoffeeShop::findOrfail($id);

        // Handle image
        if ($request->hasFile('img')) {
            $file = $request->file('img');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            $validated['img'] = 'uploads/' . $filename;
        } else {
            // Keep old image if no new file is uploaded
            $validated['img'] = $coffees->img;
        }

        // Update
        $coffees->update($validated);

        return redirect()->back()->with('message', 'Coffee updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $coffees = CoffeeShop::findOrFail($id);
        $coffees->delete();

        return redirect()->back()->with('messagedelete', 'Book deleted successfully!');
    }
}
